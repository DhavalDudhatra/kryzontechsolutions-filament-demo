PHASE 2: AUDIT - Issues Table
================================

A. CODE QUALITY ISSUES

| ID | Severity | Area | File:Line | Problem | Proof | Fix Plan |
|----|----------|------|-----------|---------|-------|----------|
| CQ-01 | High | StorefrontController | 120-148 | Checkout method builds $quantities from raw query params without proper validation; can be manipulated to add arbitrary products to order | $request->query('cart') is decoded and used directly; $request->integer('product') has no exists check | Wrap in validation, use FormRequest, verify products exist and have stock before creating order |
| CQ-02 | High | CustomerAccountController | 17-27 | N+1 query pattern: $orders counted 3 times via clone, each triggering separate query | `orderCount`, `openOrderCount`, `paidTotal` each run `(clone $orders)->count()` - 3 separate queries | Create a single query with conditional aggregation or combine into one scoped query |
| CQ-03 | High | CustomerAccountController | 86-99 | Same N+1 pattern in profile() method - orders counted twice | `orderCount` and `openOrderCount` each run `(clone $orders)->count()` on separate query | Same as CQ-02 - combine into single query |
| CQ-04 | Medium | StorefrontController | 18-31 | contact() method - SettingsStore::get() values could be null, no fallback | `SettingsStore::get('contact_email')` etc. could return null if not set | Add default values or null coalescing |
| CQ-05 | Medium | ProductController | 17 | Schema::hasColumn('products', 'brand_id') called on every product index request | No caching; runs DB schema check on every page load | Cache in service provider or determine at migration time |
| CQ-06 | Medium | Multiple controllers | Various | $request->validate() without try-catch in several places | CustomerAuthController login/register, registerStore can throw unhandled ValidationException | Add try-catch blocks or use FormRequests with built-in handling |
| CQ-07 | Low | Various | Various | Magic numbers: 50, 100, 255, 49, 500 etc. scattered | `max:50`, `max:100`, `min:1`, `shipping_fee => '49'`, `free_shipping_threshold => '500'` | Extract to config/env constants |

B. SECURITY ISSUES (OWASP)

| ID | Severity | Area | File:Line | Problem | Proof | Fix Plan |
|----|----------|------|-----------|---------|-------|----------|
| SEC-01 | Critical | Order placement | StorefrontController | No rate limiting on /orders.post beyond throttle middleware | Route has `throttle:orders` but value unknown; potential brute force | Set specific rate limits; add CAPTCHA for repeated failures |
| SEC-02 | High | Cart/price tampering | StorefrontController validateCart | Client-side only; server validates but returns raw $e->message() | Validation exists but error format not standardized for API consumers | Standardize JSON error response format |
| SEC-03 | High | Password reset | CustomerAuthController | Confirms if email exists in system | `Auth::attempt` returns false generically, but password reset flow may leak existence | Use generic "reset link sent" message regardless of user existence |
| SEC-04 | High | CSRF on forms | Various POST routes | Relying on default Laravel CSRF protection | Need to verify all forms have @csrf blades | Ensure all POST routes protected |
| SEC-05 | Medium | File upload | Not explicitly found | No file upload validation in controllers found | Need to check if any upload endpoints exist | Add file type/size validation if needed |
| SEC-06 | Medium | SQL injection risk | OrderService syncItems | Raw stock decrement without parameterized checks | Need to examine OrderService stock logic | Use Eloquent parameter binding, add stock checks |
| SEC-07 | Medium | Access control | CustomerAccountController show() | Uses abort_unless but only checks user_id | `$order->user_id === $request->user()->id` - could miss relationship checks | Add proper authorization policies |
| SEC-08 | Low | Security headers | Not explicitly configured | No custom security headers middleware seen | Need to verify HandleInertiaRequests and HandleAppearance middleware | Review and add recommended headers |

C. FUNCTIONALITY ISSUES

| ID | Severity | Area | File:Line | Problem | Proof | Fix Plan |
|----|----------|------|-----------|---------|-------|----------|
| F-01 | Critical | Stock management | OrderService syncItems | Stock decrement without checking available stock first | Line 237 check happens after decrement would occur; race condition possible | Check stock before decrement; use DB transactions with savepoints |
| F-02 | High | Cart empty state | StorefrontController checkout | Redirects with error if cart empty, but checkout can be accessed directly | User can type /checkout without cart param | Add proper redirect and session check |
| F-03 | High | Validation errors | CustomerAuthController | ValidationException thrown without catching; Inertia handles it but UX may suffer | `throw ValidationException::withMessages()` in login/register | Add consistent error handling |
| F-04 | Medium | Wishlist product deleted | CustomerWishlistController index | No filter for trashed/deleted products | Wishlist items may reference deleted products | Add soft delete check or filter in query |
| F-05 | Medium | Address default race condition | CustomerAddressController | Multiple requests setting is_default simultaneously | Lines 53-55, 83-85 update without locking | Use database locking or atomic operations |
| F-06 | Low | Profile order counts | CustomerAccountController profile | Same N+1 issue as dashboard | Lines 85-99 counts orders twice | Combine queries |
| F-07 | Low | 404 handling | StorefrontController contentPage | firstOrFail() throws 404 if page not found | ContentPage::where('slug', $slug)->firstOrFail() | Use first() with fallback default page |

D. DESIGN & UX ISSUES

| ID | Severity | Area | File:Line | Problem | Proof | Fix Plan |
|----|----------|------|-----------|---------|-------|----------|
| UX-01 | High | Inconsistent validation errors | Various | Different error formats across controllers | Some return JSON, some redirect with withErrors, some throw | Standardize on one approach per context |
| UX-02 | Medium | Empty states | Multiple pages | No empty state handling when data is empty | Product cart empty, no orders, empty wishlist | Add frontend empty state components |
| UX-03 | Low | Focus/hover states | Resources/css | Need to verify design system consistency | Review design-system.css and filament assets | Unify spacing, colors, typography |
| UX-04 | Low | Responsive design | Resources/js | Need to verify mobile breakpoints | Check use-mobile.tsx and responsive components | Test at 360px, 768px, 1024px, 1440px |

E. PERFORMANCE & SEO ISSUES

| ID | Severity | Area | File:Line | Problem | Proof | Fix Plan |
|----|----------|------|-----------|---------|-------|----------|
| P-01 | High | Missing meta tags | Not found | No <title>, meta descriptions, OG tags seen in views | Need to check layouts/app.blade.php and pages | Add meta tag components |
| P-02 | High | No pagination on order lists | CustomerAccountController | paginate(10) is present but verify frontend handles | Orders listing has pagination | Ensure Inertia component handles pagination |
| P-03 | Medium | Canonical URLs | Not configured | No <link rel="canonical"> seen | Need to verify | Add canonical URL generation |
| P-04 | Medium | Sitemap/robots.txt | Not found | Need to check public directory | Check for sitemap.xml and robots.txt | Create if missing |
| P-05 | Low | Heavy queries | ProductController index | Schema::hasColumn on every request | Line 17 runs schema check per page load | Cache the result |
| P-06 | Low | Image optimization | Products | No srcset or WebP conversion seen | Product images use image_url | Implement responsive images |

SUMMARY: 
- Critical: 3 (CQ-01 variant, F-01, SEC-01)
- High: 8 (CQ-02, CQ-03, SEC-02 through SEC-04, F-02, F-03)
- Medium: 7 (CQ-04, CQ-05, SEC-05 through SEC-06, F-04, F-05, P-02, P-03, P-04)
- Low: 10 (CQ-06, CQ-07, SEC-07, F-05, F-06, UX-02 through UX-04, P-05, P-06, plus others)

NEXT: Phase 3 - Fix in priority order: Critical first, then High, then Medium, then Low.