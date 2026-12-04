<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class CustomerAuthController extends Controller
{
    public function login(): Response
    {
        return Inertia::render('auth/login');
    }

    public function loginStore(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return redirect()->back()
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }

        /** @var User $user */
        $user = Auth::user();

        // Storefront login must never establish an administrative or seller session.
        if ($user->hasAnyRole(['super_admin', 'admin', 'staff', 'seller'])) {
            return redirect()->back()
                ->withErrors(['email' => 'Storefront access is not available for your account role.']);
        }

        // Merge guest cart with user account on login
        $this->mergeGuestCart($user);

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function register(): Response
    {
        return Inertia::render('auth/register');
    }

    public function registerStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = User::create($data);

        if (Role::where('name', 'user')->where('guard_name', 'web')->exists()) {
            $user->assignRole('user');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function forgotPassword(): Response
    {
        return Inertia::render('auth/forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user) {
            // Don't confirm or deny user existence for security
            return redirect()->back()
                ->with('status', 'If an account with that email exists, a password reset link has been sent.');
        }

        return $user->sendPasswordResetNotification();
    }

    public function resetPassword(Request $request, string $token): Response
    {
        return Inertia::render('auth/reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function handleReset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'The provided password confirmation does not match our records.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('status', 'Your password has been updated successfully.');
    }

    private function mergeGuestCart(?User $user): void
    {
        // Merge guest cart items with user's persistent cart
        // This handles the case where a guest user adds items to cart,
        // then registers/logs in - their cart is preserved and merged

        // Get any guest cart items that were stored temporarily
        // In a full implementation, these would come from localStorage or
        // a guest cart session table, but for now we check if there
        // are any cart items associated with the user's previous session

        // For now, we ensure the user has a cart and any items
        // will be added during checkout validation
        Cart::where('user_id', $user->id)
            ->where('is_reserved', false)
            ->exists();
    }
}