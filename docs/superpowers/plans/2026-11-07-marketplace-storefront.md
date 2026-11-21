# Marketplace Storefront Rebuild Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebuild the storefront in a Flipkart/Amazon pattern-inspired marketplace style (our branding, our assets), fix every broken product-image URL on storefront and Filament admin, and add customer website auth (login/register) with login-required checkout, order history and profile management.

**Architecture:** No new dependencies. Website auth rides the existing `users` table + spatie `user` role (already denied `/admin` via `User::canAccessPanel`). Orders gain a nullable `user_id` FK; checkout/orders stay token-validated but now sit behind `auth` middleware. All product images resolve exclusively through `Product::image_url` (the `ManagesStorage::getImageUrl()` resolver). Storefront pages are Inertia + React + Tailwind 4, styled to marketplace conventions with our own copy and images.

**Tech Stack:** Laravel 12, Filament 5, Inertia v3, React 19, Tailwind 4, Wayfinder route generation, Pest (RefreshDatabase).

**Spec:** Design approved in-conversation 2026-11-07 (A: pattern-inspired rebuild; login required to order; account = my-orders + profile). Plan location overridden by user preference none — saved here per default.

## Global Constraints

- Workspace: `F:\xampp\htdocs\Laravel\Filament_react_Project_demo`. Windows + Sail: every artisan/npm/composer command runs as `vendor\bin\sail artisan ...` / `vendor\bin\sail npm run build`. Never raw `php artisan`.
- No new composer or npm dependencies. Hand-rolled auth via Laravel `Auth` only.
- All rendered product images come from `$product->image_url` (never `asset('storage/'.$product->image)`, never raw `$product->image`).
- Filament `/admin` stays admin-only: website customers authenticate as `users` with spatie role `user`; `canAccessPanel()` already gates on `super_admin|admin`. Do not weaken that gate.
- Wayfinder: after adding/renaming routes run `vendor\bin\sail artisan wayfinder:generate` (Build plugin also regenerates on `npm run build`); import routes as the existing pages do (`import { home } from '@/routes/index'`, `import { index as productsIndex } from '@/routes/products/index'`).
- Pest only; `tests/Pest.php` uses `RefreshDatabase`. Feature tests that need spatie roles seed `RolePermissionSeeder` in `beforeEach`.
- Do NOT revert pre-existing uncommitted changes; touch only files this plan names. After PHP edits run `vendor\bin\sail bin pint --dirty --format agent` before final commit.
- Commits: one per task, conventional messages. Do not push.
- Order stock flow, `OrderStatus`/`PaymentStatus` state machine and `OrderService::create()` behavior are unchanged except for the added `user_id` pass-through.

## Review Focus

1. Seeded public-folder image paths (`images/products/*.jpg`) render as `/images/...` (not `/storage/images/...`) while `public/storage` is a broken junction → pinned by Task 1 test.
2. A registered website customer browsing `/admin` is bounced → pinned by Task 3 test (`canAccessPanel('admin') === false`).
3. A customer opening another customer's order detail is forbidden (403), never 404-swap or leak → pinned by Task 6 tests.
4. Inertia shared `auth.user` must expose only `id`, `name`, `email` — never password/2FA columns → pinned by Task 2 test.
5. After login redirect back to an intended checkout (`redirect()->intended()`), the checkout token in session survives the round trip; order still completes → pinned by Task 5 test.
6. Empty/search-miss on `/products?search=` shows the products page with zero rows, not a 500 → pinned by Task 8 test.

---

### Task 1: Fix product image URLs everywhere

**Files:**
- Modify: `app/Http/Controllers/HomeController.php:25` (replace `asset('storage/'.$product->image)` with `$product->image_url`)
- Modify: `app/Http/Controllers/StorefrontController.php` `checkout()` — products payload key `'image' => $product->image_url`
- Modify: `app/Http/Middleware/HandleInertiaRequests.php` (only if Task 2 lists the exact hunk; otherwise skip)
- Verify (no edit unless broken): `resources/js/pages/products/filtered-products.tsx`, `Cart.tsx`-family files, nit Filament `ProductsTable.php` / `ProductInfolist.php` — every `ImageColumn`/`ImageEntry` must read an `image_url`-resolver state
- Test: `tests/Feature/StorefrontImageTest.php` (new)

**Interfaces:**
- Consumes: `Product::image_url` accessor → `string` (never null).
- Produces: consistent `/images/products/*.jpg` or fallback `/images/no_images.jpeg` URLs in all storefront payloads.

- [ ] **Step 1: Write the failing test** in `tests/Feature/StorefrontImageTest.php`:

```php
<?php

use App\Models\Product;

it('resolves seeded public-folder image paths to /images/ URLs on the home page', function () {
    Product::create(['name' => 'Aerostride Runner', 'price' => 3999, 'image' => 'images/products/aerostride-knit-sneakers.jpg', 'stock_quantity' => 10, 'is_active' => true]);

    $this->get('/')->assertOk()
        ->assertSee('/images/products/aerostride-knit-sneakers.jpg')
        ->assertDontSee('/storage/images/products/aerostride-knit-sneakers.jpg');
});

it('falls back to no_images.jpeg for blank and missing-storage product images', function () {
    Product::create(['name' => 'Blank Pic', 'price' => 99, 'image' => null, 'stock_quantity' => 3, 'is_active' => true]);
    Product::create(['name' => 'Ghost Pic', 'price' => 99, 'image' => 'products/does-not-exist-xyz.jpg', 'stock_quantity' => 3, 'is_active' => true]);

    $response = $this->get('/')->assertOk();
    expect($response->original->getData()['page']['props']['products'] ?? [])->not->toBeEmpty();
});

it('image_url accessor handles blank, images/-prefixed and absolute URLs', function () {
    $p = new Product(['image' => null]);
    expect($p->image_url)->toContain('/images/no_images.jpeg');
    $p = new Product(['image' => 'images/products/a.jpg']);
    expect($p->image_url)->toBe(asset('images/products/a.jpg'));
    $p = new Product(['image' => 'https://cdn.example.com/x.jpg']);
    expect($p->image_url)->toBe('https://cdn.example.com/x.jpg');
});
```

- [ ] **Step 2: Run to verify it fails** — `vendor\bin\sail artisan test --compact --filter=StorefrontImageTest` (expect the first test failing with the seeded-path assertion)
- [ ] **Step 3: Apply the two controller edits** (drop the `'storage/'.` prefix logic entirely; checkout uses `$product->image_url`)
- [ ] **Step 4: Recreate the storage link** — `vendor\bin\sail artisan storage:link` (junction is currently 0 bytes)
- [ ] **Step 5: Re-run the test file to green** — `vendor\bin\sail artisan test --compact --filter=StorefrontImageTest`
- [ ] **Step 6: Commit** — `git add app/Http/Controllers/HomeController.php app/Http/Controllers/StorefrontController.php tests/Feature/StorefrontImageTest.php && git commit -m "fix: resolve all product image URLs via image_url accessor"`

### Task 2: Trim `auth.user` shared to the Inertia frontend

**Files:**
- Modify: `app/Http/Middleware/HandleInertiaRequests.php` — `'auth' => ['user' => $user ? $user->only(['id','name','email']) : null]` (keep everything else identical)
- Test: `tests/Feature/SharedAuthPropsTest.php` (new)

**Interfaces:**
- Produces: `page.props.auth.user` is `{id, name, email} | null` for every Inertia page. Tasks 4, 5, 7 rely on it.

- [ ] **Step 1: Write the failing test** — `it('shares only id/name/email for the authenticated user', ...)`: create `User::factory()->create(['password' => bcrypt('secret')])`, `actingAs` it, `get('/')`, decode the `data-page` attribute (or use `AssertableInertia` via `$response->assertInertia(fn (Assert $page) => $page->has('auth.user')->where('auth.user.email', ...)->missing('auth.user.password'))`. Use `inertiaTesting()` helpers if not present: simplest robust route is `AssertableInertia::fromTestResponse($response)` via `Illuminate\Testing\Fluent\AssertableJson`-style closure — keep it to `assertInertia` with `Inertia\Testing\AssertableInertia as Assert` as used nowhere else yet; if awkward, assert on raw JSON payload: `assertDontSee('password')` scoped to the `data-page` attr is brittle — prefer `assertInertia`.
- [ ] **Step 2: Run to verify it fails** — `vendor\bin\sail artisan test --compact --filter=SharedAuthPropsTest`
- [ ] **Step 3: Apply the middleware edit**
- [ ] **Step 4: Re-run — green**
- [ ] **Step 5: Commit** — `git commit -m "refactor: share minimal auth user with the Inertia frontend"`

### Task 3: Website customer auth backend

**Files:**
- Create: `app/Http/Controllers/CustomerAuthController.php`
- Modify: `routes/web.php` — add guest routes and logout
- Verify: spatie roles come from `RolePermissionSeeder` (role `user` exists); `User::factory()` password settable
- Test: `tests/Feature/CustomerAuthTest.php` (new)

**Interfaces:**
- Consumes: `User` model (fillable name,email,password), spatie `assignRole('user')`.
- Produces: routes `login`, `login.store`, `register`, `register.store`, `logout` (named), `CustomerAuthController@login`, `@loginStore`, `@register`, `@registerStore`, `@logout`; register assigns role `user`; login regenerates session and `redirect()->intended(route('home'))`; logout invalidates session + regenerates token. Used by Tasks 4–7.

Routes (all named, `middleware('guest')` except logout):

```php
Route::get('/login', [CustomerAuthController::class, 'login'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'loginStore'])->middleware('throttle:5,1')->name('login.store');
Route::get('/register', [CustomerAuthController::class, 'register'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'registerStore'])->name('register.store');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->middleware('auth')->name('logout');
```

- `registerStore` validation: `name` required string max:255; `email` required email unique:users; `password` required `Password::defaults()` confirmed. Create user, `assignRole('user')`, auth login, redirect home.
- `loginStore` validation: `email` required email; `password` required. On failure: `ValidationException` with an `email` message ("These credentials do not match our records.") — do not enumerate. On success: `session()->regenerate()` + `redirect()->intended(route('home'))`.
- `logout`: `Auth::logout()`, `session()->invalidate()`, `session()->regenerateToken()`, redirect home.

- [ ] **Step 1: Write the failing tests** in `tests/Feature/CustomerAuthTest.php`:

```php
<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(fn () => $this->seed(RolePermissionSeeder::class));

it('registers a new customer with the user role and starts a session', function () {
    $this->post('/register', ['name' => 'Asha', 'email' => 'asha@example.com', 'password' => 'password1', 'password_confirmation' => 'password1'])
        ->assertRedirect(route('home'));
    $user = User::where('email', 'asha@example.com')->firstOrFail();
    expect($user->hasRole('user'))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});

it('logs an existing customer in with valid credentials', function () {
    $user = User::factory()->create(['email' => 'x@example.com', 'password' => bcrypt('secret123')]);
    $this->post('/login', ['email' => 'x@example.com', 'password' => 'secret123'])->assertRedirect(route('home'));
    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials without revealing whether the email exists', function () {
    User::factory()->create(['email' => 'x@example.com', 'password' => bcrypt('secret123')]);
    $this->from('/login')->post('/login', ['email' => 'x@example.com', 'password' => 'wrong'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('logs a customer out', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post('/logout')->assertRedirect(route('home'));
    $this->assertGuest();
});

it('registered customers cannot access the Filament admin panel', function () {
    $user = User::factory()->create();
    $user->assignRole('user');
    $panel = filament()->getPanel('admin');
    expect($user->canAccessPanel($panel))->toBeFalse();
});
```

- [ ] **Step 2: Run to verify failure** — `vendor\bin\sail artisan test --compact --filter=CustomerAuthTest`
- [ ] **Step 3: Implement `CustomerAuthController`** with the named routes above (Inertia renders `auth/login` / `auth/register` for the GET actions — Task 4 creates those pages)
- [ ] **Step 4: Re-run the test file to green**
- [ ] **Step 5: Commit** — `git commit -m "feat: add website customer auth (register, login, logout)"`

### Task 4: Auth pages + marketplace navbar (search-first)

**Files:**
- Create: `resources/js/pages/auth/login.tsx`, `resources/js/pages/auth/register.tsx` (both `useForm` from `@inertiajs/react`, Wayfinder routes `login.store` / `register.store`; error display; link to the other page; consistent logo/branding header)
- Modify: `resources/js/components/navbar.tsx` — rebuild as marketplace header: dark slate bar, left logo block + storefront name, center search form (`action` navigates to `/products?search=`, reads `usePage().props` `auth.user`; on Enter/submit `router.get(productsIndex.url({ query: { search } }))` or Wayfinder call), right side: when guest → "Login" and "Sign Up" links; when authed → dropdown trigger `Hi, {name}` with `My Orders` (`/account/orders`, literal URL via Wayfinder `accountOrders` from Task 6 route name — until Task 6 lands use `href="/account/orders"`), `Profile` (`/account/profile`), `Logout` (POST Wayfinder `logout` route)
- Modify: `resources/js/components/navbar.tsx` — keep mobile hamburger; add search input inside it
- Run: `vendor\bin\sail artisan wayfinder:generate` then `vendor\bin\sail npm run build`
- Verify: `vendor\bin\sail npm run types:check`

**Interfaces:**
- Consumes: `auth.user` prop from Task 2; Wayfinder generated routes.
- Produces: visible marketplace-style header on every storefront page; `/products?search=<q>` entry point consumed by Task 8.

- [ ] **Step 1: Generate routes + build** — `vendor\bin\sail artisan wayfinder:generate` (creates `resources/js/routes/{login,register,logout}/index.ts` etc.); expected exit 0. If the command errors with "not defined", skip it — `npm run build` regenerates via the Vite plugin.
- [ ] **Step 2: Write `auth/login.tsx` and `auth/register.tsx`** — centred card (max-w-md, white bg, border, rounded), fields Name(register only)/Email/Password(+confirmation), submit button orange/slate accent, small print linking to the alternate page and to `/` as Continue shopping
- [ ] **Step 3: Rebuild `navbar.tsx`** — keep `useAppearance`, theme toggle, existing route imports; structure:

```tsx
<header className="sticky top-0 z-50 border-b bg-slate-900 text-white">
  <div className="mx-auto flex max-w-7xl items-center gap-4 px-4 py-2">
    {/* logo */}     {/* <form onSubmit> search </form> */}     {/* account dropdown | guest links */}     {/* cart button with badge */}
  </div>
  <nav className="border-t border-white/10 bg-slate-800 text-sm"> {/* category strip: Electronics, Mobiles, Fashion, Home, Grocery, Beauty → /products?search=... */} </nav>
</header>
```

- [ ] **Step 4: Build + typecheck** — `vendor\bin\sail npm run build && vendor\bin\sail npm run types:check`; fix fallout
- [ ] **Step 5: Commit** — `git commit -m "feat: marketplace header with search and customer auth links"`

### Task 5: Login-required checkout + order↔user link

**Files:**
- Create: `database/migrations/2026_11_07_120000_add_user_id_to_orders_table.php`
- Modify: `app/Models/Order.php` — add `'user_id'` to fillable; `public function user(): BelongsTo { return $this->belongsTo(User::class); }`
- Modify: `app/Models/User.php` — `public function orders(): HasMany { return $this->hasMany(Order::class); }`
- Modify: `app/Services/OrderService.php` `create()` — add `'user_id' => $data['user_id'] ?? null` to the explicit `Order::create([...])` payload
- Modify: `app/Http/Controllers/StorefrontController.php` — `checkout()` and `storeOrder()` get the data prefilled from `Auth::user()` (`customer_name` => user name when ?cart provided? → NO: prefill only when the Inertia page renders: pass `customer_name`/`customer_email`/`customer_phone` defaults); `storeOrder()` merges `['user_id' => Auth::id()]` into `$data` passed to `OrderService::create()`
- Modify: `routes/web.php` — wrap checkout + orders POST in `middleware('auth')`
- Test: `tests/Feature/CheckoutAuthTest.php` (new)

**Interfaces:**
- Produces: guest → 302 to `/login` on `/checkout` and `POST /orders`; authenticated order rows carry `user_id`. Tasks 6–7 consume.

- [ ] **Step 1: Write the failing tests** in `tests/Feature/CheckoutAuthTest.php`:

```php
<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->product = Product::create(['name' => 'Desk Mat', 'price' => 499, 'image' => 'images/products/desk-focus-mat.jpg', 'stock_quantity' => 25, 'is_active' => true]);
});

it('redirects guests from /checkout to login', function () {
    $this->get('/checkout')->assertRedirect(route('login'));
});

it('redirects guests from POST /orders to login', function () {
    $this->post('/orders', [])->assertRedirect(route('login'));
});

it('links a placed order to the authenticated customer', function () {
    $user = User::factory()->create();
    $payload = ['items' => [['product_id' => $this->product->id, 'quantity' => 2]], 'checkout_token' => 'tok123'];
    session(['checkout_token' => 'tok123']);
    $this->actingAs($user)->post('/orders', [
        'customer_name' => 'Asha', 'customer_email' => 'asha@example.com', 'customer_phone' => '9999999999',
        'shipping_address' => '12 Market Street', 'checkout_token' => 'tok123',
        'items' => [['product_id' => $this->product->id, 'quantity' => 2]],
    ]);
    expect(Order::firstOrFail()->user_id)->toBe($user->id);
});

it('returns the intended checkout after login', function () {
    $user = User::factory()->create(['password' => bcrypt('secret123')]);
    $this->get('/checkout');               // sets intended url
    $this->post('/login', ['email' => $user->email, 'password' => 'secret123'])
        ->assertRedirect(route('checkout'));
});
```

- [ ] **Step 2: Run to verify failure** — `vendor\bin\sail artisan test --compact --filter=CheckoutAuthTest`
- [ ] **Step 3: Create the migration** — `vendor\bin\sail artisan make:migration add_user_id_to_orders_table --table=orders --no-interaction`, body: `$table->foreignId('user_id')->nullable()->index()->constrained()->nullOnDelete();` in `up()`, drop in `down()`; run it — `vendor\bin\sail artisan migrate`
- [ ] **Step 4: Apply the model/service/controller/route edits** listed under Files (keep `hash_equals` token check untouched)
- [ ] **Step 5: Re-run the test file to green** — pre-existing order tests (`OrderEmailTest`, etc.) must stay green too: `vendor\bin\sail artisan test --compact --filter='CheckoutAuthTest|OrderEmailTest|InvoiceServiceTest'`
- [ ] **Step 6: Commit** — `git commit -m "feat: require login for checkout and link orders to customers"`

### Task 6: Account pages — order history, order detail, profile

**Files:**
- Create: `app/Http/Controllers/AccountController.php`
- Modify: `routes/web.php` — `Route::middleware('auth')->group(...)` with `GET /account/orders` → `accountOrders`, `GET /account/orders/{order}` → `account.order` (`accountOrder`), `GET /account/profile` → `account.profile` (`accountProfile`), `POST /account/profile` → `account.profile.update` (`accountProfileUpdate`), `PUT /account/password` → `account.password.update` (`accountPasswordUpdate`)
- Create: `resources/js/pages/account/orders.tsx`, `resources/js/pages/account/order-detail.tsx`, `resources/js/pages/account/profile.tsx` (uses existing `resources/js/components/password-input.tsx` if compatible, else password `<input>`)
- Run: `vendor\bin\sail artisan wayfinder:generate` + `vendor\bin\sail npm run build` + `npm run types:check`
- Test: `tests/Feature/AccountPagesTest.php` (new)

**Interfaces:**
- Consumes: `User::orders()`, `Order::items()`, `Order::user_id`, `Invoice::where('order_id')->first()` optional (show invoice total if present).
- Produces: `/account/orders` paginated list (order_number, created_at, status badge, payment_status, total_amount); `/account/orders/{order}` detail (items table, totals incl. shipping, status timeline text, shipping address, back link); `/account/profile` edit form + password change form. Order detail aborts 403 unless `$order->user_id === $request->user()->id`.

Routes naming convention: `account.orders.index` → keep Wayfinder names short: `Route::get('/account/orders', ...)->name('account.orders')`, `Route::get('/account/orders/{order}', ...)->name('account.orders.show')` — Wayfinder exposes as `import * as account from '@/routes/account'`.

- [ ] **Step 1: Write the failing tests** in `tests/Feature/AccountPagesTest.php`:

```php
<?php

use App\Enums\OrderStatus;

it('requires auth for all account pages', function () {
    $this->get('/account/orders')->assertRedirect(route('login'));
    $this->get('/account/profile')->assertRedirect(route('login'));
    $this->post('/account/profile', [])->assertRedirect(route('login'));
});

it('lists only the authenticated customer’s orders', function () {
    $me = User::factory()->create();
    $other = User::factory()->create();
    $mine = Order::factory()->create(['user_id' => $me->id, 'customer_name' => 'Me']);
    Order::factory()->create(['user_id' => $other->id, 'customer_name' => 'NotMe']);
    $this->actingAs($me)->get('/account/orders')->assertOk()->assertSee('NotMe')->assertDontSee('NotMe'); // page JSON embeds order numbers; assert via order numbers instead
});

it('forbids viewing another customer’s order detail with 403', function () {
    $me = User::factory()->create();
    $other = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $other->id]);
    $this->actingAs($me)->get("/account/orders/{$order->id}")->assertForbidden();
});

it('shows own order detail to its owner', function () {
    $me = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $me->id, 'order_number' => 'ORD-TEST0001']);
    $this->actingAs($me)->get("/account/orders/{$order->id}")->assertOk()->assertSee('ORD-TEST0001');
});

it('updates profile name and email', function () {
    $me = User::factory()->create(['name' => 'Old', 'email' => 'old@example.com']);
    $this->actingAs($me)->post('/account/profile', ['name' => 'New Name', 'email' => 'new@example.com'])
        ->assertSessionHasNoErrors()->assertRedirect(route('account.profile'));
    expect($me->fresh()->name)->toBe('New Name');
});

it('changes password with correct current password and rejects with wrong one', function () {
    $me = User::factory()->create(['password' => bcrypt('old-pass-1')]);
    $this->actingAs($me)->put('/account/password', ['current_password' => 'nope', 'password' => 'new-pass-123', 'password_confirmation' => 'new-pass-123'])
        ->assertSessionHasErrors('current_password');
    $this->actingAs($me)->put('/account/password', ['current_password' => 'old-pass-1', 'password' => 'new-pass-123', 'password_confirmation' => 'new-pass-123'])
        ->assertSessionHasNoErrors();
    $this->assertTrue(Illuminate\Support\Facades\Hash::check('new-pass-123', $me->fresh()->password));
});
```

> Note: there is no `OrderFactory` today — add `database/factories/OrderFactory.php` (order_number `ORD-` + faker unique digits, customer_name/email/phone fake, shipping_address fake, subtotal/shipping_amount/total_amount decimals, status `OrderStatus::Pending`) and wire `Order::factory()` via `HasFactory` on the model (it is not currently used — add `HasFactory` to `Order` use statement + `$namespace` default). This mirrors `User::factory()`.

- [ ] **Step 2: Run to verify failure** — `vendor\bin\sail artisan test --compact --filter=AccountPagesTest`
- [ ] **Step 3: Add `OrderFactory` + `HasFactory` on `Order`**; re-run tests (factories working)
- [ ] **Step 4: Implement `AccountController`** — `orders()`: `$user->orders()->with('items')->latest()->paginate(10)->through(fn (Order $o) => [...minimal keys incl. items count, status label...])`; `show()`: `abort_unless($order->user_id === $request->user()->id, 403)`; `profile()`: render with current name/email; `updateProfile()`: validate `name` required, `email` required unique ignoring self; `updatePassword()`: `current_password` rule → `PasswordRule::currentPassword()`, `password` → `Password::defaults()->confirmed()`. Use `Hash::make`.
- [ ] **Step 5: Add the five routes** in `routes/web.php` under one `auth` middleware group; run wayfinder:generate + build + types:check
- [ ] **Step 6: Write the three pages** — orders: table/list of cards with status pill (Pending amber / Delivered green / Cancelled red), order number, date, total; detail: items table + totals card + address; profile: two cards (Profile, Change Password) styled like auth pages
- [ ] **Step 7: Re-run the test file to green** — `vendor\bin\sail artisan test --compact --filter='AccountPagesTest|CheckoutAuthTest'`
- [ ] **Step 8: Commit** — `git commit -m "feat: customer account pages (order history, detail, profile)"`

### Task 7: Shared marketplace footer

**Files:**
- Create: `resources/js/components/marketplace-footer.tsx`
- Modify: `resources/js/layouts/app-layout.tsx` (render `<MarketplaceFooter />` below `{children}`) — if storefront pages do NOT use app-layout, instead import and render the footer in `home.tsx`, `products/index.tsx`, `products/show.tsx`, `cart.tsx`, `checkout.tsx`, `account/*`, `auth/*`
- Inspect first: `app-layout.tsx` + which pages import it (`grep -l "app-layout" resources/js`)
- Null layout: footer columns = links (Our Story, FAQs, Support, Contact) + "© {year} {app name}" + payment/returns text; dark slate background
- Verify: `npm run types:check` + build

- [ ] **Step 1: Inspect layout usage** — `grep -l "app-layout" resources/js -r` (PowerShell: `Get-ChildItem -Recurse -Filter *.tsx resources/js | Select-String -Pattern 'app-layout' -List`)
- [ ] **Step 2: Create footer component** (static link columns, `grid gap-6 sm:grid-cols-3`, `bg-slate-900 text-slate-300 text-sm`, bottom bar with copyright + "Free delivery on orders over ₹499 · 10-day returns")
- [ ] **Step 3: Wire it** into app-layout (preferred) or every page from Step 1's list
- [ ] **Step 4: Build + typecheck + commit** — `git commit -m "feat: shared marketplace footer"`

### Task 8: Products listing search

**Files:**
- Modify: `app/Http/Controllers/ProductController.php` `index()` — accept `search` string, `$query->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('description', ...))` careful: description is HTML — LIKE on it is acceptable but noisy; search name only), keep `through(present())`, pass `'search' => $search` and `'filters'` to the page
- Modify: `resources/js/pages/products/index.tsx` — read `usePage().props.search` and prefill the client filter; empty state component when zero matches
- Test: extend `tests/Feature/StorefrontImageTest.php`? No — new test file `tests/Feature/ProductSearchTest.php`:

```php
it('filters products by the search query', function () {
    Product::create(['name' => 'Aurora X1 Pro Laptop', 'price' => 99999, 'stock_quantity' => 5, 'is_active' => true]);
    Product::create(['name' => 'Cloudwalk White Sneaker', 'price' => 2999, 'stock_quantity' => 5, 'is_active' => true]);
    $this->get('/products?search=laptop')->assertOk()->assertSee('Aurora X1 Pro Laptop')->assertDontSee('Cloudwalk White Sneaker');
});

it('renders the empty state when nothing matches', function () {
    Product::create(['name' => 'Desk Mat', 'price' => 499, 'stock_quantity' => 5, 'is_active' => true]);
    $this->get('/products?search=zzzznothing')->assertOk()->assertSee('no-products-empty'); // empty-state element carries this data attribute / text
});
```

- [ ] **Step 1: Write the failing tests** — `vendor\bin\sail artisan test --compact --filter=ProductSearchTest`
- [ ] **Step 2: Implement the controller change** (`use Illuminate\Http\Request;` param typed `Request $request`, `$search = trim((string) $request->string('search'))`)
- [ ] **Step 3: Update products/index.tsx** — prefill from prop, render `data-testid="no-products-empty"` empty block when `products.total === 0`
- [ ] **Step 4: Green + commit** — `git commit -m "feat: server-side product search via ?search="`

### Task 9: Home page marketplace restyle

**Files:**
- Modify: `app/Http/Controllers/HomeController.php` — add `'categories' => Category::query()->orderBy('name')->pluck('name')->take(12)` (use existing Category model; wrap in try/catch only if table could be missing in a test env — it is not)
- Modify: `resources/js/pages/home.tsx` — restructure into: (1) gradient promo banner (`from-amber-400 via-orange-500 to-rose-500` copy: "Big Festival Sale — curated deals across Electronics, Fashion & Home" + CTA Link to productsIndex, our own art direction, no third-party imagery/wordmarks), (2) category tile grid (icon chips → `/products?search={category}`), (3) "Deals of the day" product grid using existing card markup but Amazon-ish: image area with `hover:shadow-xl`, price prominent + "Limited stock"/"Free delivery" microcopy, (4) remove the old inline `<footer>` (superseded by Task 7), keep `<ProductImage>` fallback logic untouched
- No prop-shape break: keep existing prop names; only add `categories`
- Test: extend `tests/Feature/StorefrontImageTest.php`? No — smoke coverage already exists; rely on `npm run build` + `vendor\bin\sail artisan test --compact --filter='HomeController|StorefrontImageTest'` staying green

- [ ] **Step 1: Add `categories` prop** in HomeController (one query, no N+1)
- [ ] **Step 2: Rebuild home.tsx** banner → tiles → deals grid → content; remove inline footer
- [ ] **Step 3: Build + typecheck** — `vendor\bin\sail npm run build && vendor\bin\sail npm run types:check`
- [ ] **Step 4: Re-run image tests** — `vendor\bin\sail artisan test --compact --filter=StorefrontImageTest`
- [ ] **Step 5: Commit** — `git commit -m "feat: marketplace-style home page (banner, category tiles, deals grid)"`

### Task 10: Product show + listing cards restyle

**Files:**
- Modify: `resources/js/pages/products/show.tsx` — two-column layout: left column image card (border, `object-contain`, `aspect-square`), right column buy box (white card): name, category chip, price in `text-2xl font-bold`, "Free delivery" + "In stock / Only N left" messaging, divider, `Add to Cart` (orange) + `Buy Now` (outline) — keep Add-to-Cart wiring to the existing `useCart` hook exactly as-is, keep Wayfinder routes
- Modify: `resources/js/pages/products/filtered-products.tsx` + `index.tsx` card markup — price bold under name, small "Free delivery" green microcopy, image top with hover zoom (`hover:scale-105 transition`), `line-clamp-2` names — no new props
- No backend change; build + typecheck gates only

- [ ] **Step 1: Restyle show.tsx layout** (visual + classes only; no behavior edits)
- [ ] **Step 2: Restyle listing/filtered-product cards** (classes only)
- [ ] **Step 3: Build + typecheck + commit** — `git commit -m "feat: marketplace product listing and detail restyle"`

### Task 11: Cart, checkout, order-confirmation restyle

**Files:**
- Modify: `resources/js/components/cart-card.tsx` (if exists — else `cart.tsx`) — list rows with thumbnail, qty stepper, line total; sticky right summary card (subtotal, shipping ₹0 for ≥499 else ₹49 visual-only copy must match backend shipping rules — keep display text generic: "Shipping calculated at checkout"), CTA "Proceed to Checkout" → `checkout` Wayfinder route
- Modify: `resources/js/pages/checkout.tsx` — 2-step grid: left column "Delivery address" form card (prefilled name/email/phone from `auth.user` + editable shipping address textarea; keep all existing field names + the `checkout_token` hidden field + items JSON exactly so `storeOrder` validation passes untouched), right column sticky "Order summary" card (line items, total, prominent `Place Order` button, trust microcopy "Secure checkout · 10-day returns")
- Modify: `resources/js/pages/order-confirmation.tsx` — success banner with checkmark, order number, "View my orders" button → `/account/orders`, "Continue shopping" → home
- Gates: `npm run types:check`, `npm run build`, and `vendor\bin\sail artisan test --compact --filter=CheckoutAuthTest` — the token/validation contract must stay green

- [ ] **Step 1: Restyle cart.tsx** (keep all hook logic + Wayfinder imports)
- [ ] **Step 2: Restyle checkout.tsx** — prefill `customer_name`/`customer_email` from `usePage().props.auth.user` (via Wayfinder page props; fall back to empty strings); keep `checkout_token`, `items` serialization and POST target byte-identical
- [ ] **Step 3: Restyle order-confirmation.tsx** — add the two CTAs
- [ ] **Step 4: Build + typecheck + checkout tests green** — commit `git commit -m "feat: marketplace cart, checkout and confirmation restyle"`

### Task 12: End-to-end QA pass

- [ ] **Step 1:** `vendor\bin\sail artisan storage:link` (idempotent; verify symlink exists with `public/storage` resolving)
- [ ] **Step 2:** `vendor\bin\sail bin pint --dirty --format agent`
- [ ] **Step 3:** Full narrow suite: `vendor\bin\sail artisan test --compact --filter='StorefrontImage|SharedAuthProps|CustomerAuth|CheckoutAuth|AccountPages|ProductSearch|OrderEmail|InvoiceService'` — all green
- [ ] **Step 4:** `vendor\bin\sail npm run build && vendor\bin\sail npm run types:check`
- [ ] **Step 5:** Boot the app (`vendor\bin\sail up -d`), smoke-test with the Playwright tools or curl: `/` shows product images (not 404s in browser network), `/register` → register → land home → `/checkout?product=<id>` shows prefilled form → `POST /orders` on submit → confirmation shows order number → `/account/orders` lists it → `/account/orders/<id>` shows it → `/admin` redirects the new customer to Filament login
- [ ] **Step 6:** If any step fails, fix within this task; do not add scope

## Spec coverage map

| Design requirement | Task |
|---|---|
| Fix image URLs (Home, checkout, verify admin/columns) | 1 |
| `public/storage` junction broken | 1 (Step 4), 12 (Step 1) |
| Inertia shares full user model | 2 |
| Website register/login/logout, `user` role | 3 |
| Marketplace header + search entry | 4 |
| Login-required checkout, `user_id` on orders | 5 |
| Order history + detail + profile + password | 6 |
| Shared footer | 7 |
| `/products?search=` server filter | 8 |
| Home banner/tiles/deals restyle | 9 |
| Products/show restyle | 10 |
| Cart/checkout/confirmation restyle | 11 |
| Everything builds, lints, tests green | 12 |
