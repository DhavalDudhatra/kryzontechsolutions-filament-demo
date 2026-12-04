<?php

namespace App\Models;

use App\Support\TwoFactorSettings;
use App\Traits\ManagesStorage;
use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\Email\Concerns\InteractsWithEmailAuthentication;
use Filament\Auth\MultiFactor\Email\Contracts\HasEmailAuthentication;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use RuntimeException;
use SensitiveParameter;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Permission\Traits\HasRoles;

/**
 * User model with admin authentication and Filament 2FA support.
 *
 * @property int|string|null $created_by
 */
#[Fillable(['name', 'email', 'password', 'is_2fa_enabled', 'avatar_url'])]
#[Hidden(['password', 'remember_token', 'google2fa_secret', 'google2fa_recovery_codes'])]
class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery, HasAvatar, HasEmailAuthentication, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, InteractsWithEmailAuthentication, LogsActivity, ManagesStorage, MustVerifyEmailTrait, Notifiable;

    // Log safe profile changes without sensitive credentials.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['name', 'email', 'is_2fa_enabled', 'avatar_url'])->useLogName('access.users')->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            // Record the acting admin, only when someone is actually authenticated.
            $user->created_by = $user->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(self::class, 'created_by');
    }

    /** @return HasMany<Order, $this> */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** @return HasOne<Employee, $this> */
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    /** @return HasMany<SellerNotification, $this> */
    public function sellerNotifications(): HasMany
    {
        return $this->hasMany(SellerNotification::class);
    }

    /** @return HasMany<SupportTicket, $this> */
    public function assignedSupportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class, 'assigned_to');
    }

    /** @return HasMany<Address, $this> */
    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    /** @return HasMany<WishlistItem, $this> */
    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    // Determine admin panel access based on assigned roles and permissions.
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'seller' => $this->hasAnyRole(['super_admin', 'admin', 'seller']),
            'admin' => $this->hasAnyRole(['super_admin', 'admin', 'staff']),
            default => false,
        };
    }

    // Determine if user has customer-level access.
    public function isCustomer(): bool
    {
        return $this->hasAnyRole(['customer', 'user']);
    }

    // Determine if user has staff-level access.
    public function isStaff(): bool
    {
        return $this->hasRole('staff');
    }

    // Determine if user has seller-level access.
    public function isSeller(): bool
    {
        return $this->hasRole('seller');
    }

    // Determine if user has administrator access.
    public function isAdministrator(): bool
    {
        return $this->hasRole('admin');
    }

    // Get the merchant(s) associated with this user.
    public function merchants(): BelongsToMany
    {
        return $this->belongsToMany(Merchant::class, 'merchant_user')
            ->withPivot('role')
            ->wherePivot('role', 'seller')
            ->where('merchants.is_active', true);
    }

    /** @return Collection<int, Merchant> */
    public function getTenants(Panel $panel): Collection
    {
        return $this->merchants()->get();
    }

    // Get the primary merchant for this user from the seller pivot.
    public function getPrimaryMerchantAttribute(): ?Merchant
    {
        if ($this->relationLoaded('merchants')) {
            return $this->merchants->first();
        }

        return $this->merchants()->first();
    }

    // Check if user can access a specific merchant.
    public function canAccessMerchant(Merchant $merchant): bool
    {
        // Super admins, administrators and staff can access any merchant.
        if ($this->hasRole('super_admin') || $this->isAdministrator() || $this->isStaff()) {
            return true;
        }

        // Sellers and customers can only access merchants attached to their account.
        if ($this->isSeller() || $this->isCustomer()) {
            return $this->merchants()->whereKey($merchant->getKey())->exists();
        }

        return false;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->getImageUrl($this->avatar_url);
    }

    // 2FA: return encrypted secret (auto-decrypted by cast)
    public function getAppAuthenticationSecret(): ?string
    {
        return $this->google2fa_secret;
    }

    // 2FA: save new secret, clear recovery codes if secret removed
    public function saveAppAuthenticationSecret(#[SensitiveParameter] ?string $secret): void
    {
        $this->google2fa_secret = $secret;

        if (blank($secret)) {
            $this->google2fa_recovery_codes = null;
        }

        $this->save();
    }

    // 2FA: holder name shown in authenticator app
    public function getAppAuthenticationHolderName(): string
    {
        return $this->email;
    }

    // 2FA: return recovery codes array (or null)
    public function getAppAuthenticationRecoveryCodes(): ?array
    {
        $codes = $this->getAttribute('google2fa_recovery_codes');

        return is_array($codes) ? $codes : null;
    }

    // 2FA: save recovery codes, throw on failure
    public function saveAppAuthenticationRecoveryCodes(#[SensitiveParameter] ?array $codes): void
    {
        $this->setAttribute('google2fa_recovery_codes', $codes);

        if (! $this->save()) {
            throw new RuntimeException('Failed to save app authentication recovery codes.');
        }
    }

    // Determine Google Authenticator enrolment status from the stored secret.
    public function hasTwoFactorEnabled(): bool
    {
        return (bool) $this->is_2fa_enabled && filled($this->google2fa_secret);
    }

    // Determine whether mandatory two-factor enrolment is required by global settings.
    public function mustEnrollInTwoFactor(): bool
    {
        return TwoFactorSettings::isGloballyEnabled()
            && $this->is_2fa_enabled
            && ! $this->hasTwoFactorEnabled();
    }

    // Revoke the current authenticator secret and any unused recovery codes.
    public function resetTwoFactorAuthentication(): void
    {
        $this->google2fa_secret = null;
        $this->google2fa_recovery_codes = null;
        $this->save();
    }

    // Turn two-factor authentication off for the account and revoke its credentials.
    public function disableTwoFactorAuthentication(): void
    {
        $this->is_2fa_enabled = false;
        $this->google2fa_secret = null;
        $this->google2fa_recovery_codes = null;
        $this->save();
    }

    // Determine whether this is the last protected super administrator to prevent administrative lockout.
    public function isLastSuperAdmin(): bool
    {
        $role = (string) config('two-factor.protected_role', 'super_admin');
        if (! $this->hasRole($role)) {
            return false;
        }

        return static::query()->role($role)->count() <= 1;
    }

    // enrolment status for badges and infolists.
    public function twoFactorStatus(): string
    {
        if ($this->hasTwoFactorEnabled()) {
            return 'enabled';
        }

        if ($this->mustEnrollInTwoFactor()) {
            return 'pending';
        }

        return 'disabled';
    }

    // Get the attributes that should be cast.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'google2fa_secret' => 'encrypted',
            'google2fa_recovery_codes' => 'encrypted:array',
            'is_2fa_enabled' => 'boolean',
            'has_email_authentication' => 'boolean',
        ];
    }
}
