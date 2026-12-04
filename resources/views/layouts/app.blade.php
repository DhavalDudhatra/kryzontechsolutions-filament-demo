<!DOCTYPE html>
<html lang="en" data-theme="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KryzonMart - Premium Indian ecommerce marketplace for fashion, tech, home and more">
    <meta name="keywords" content="KryzonMart, online shopping India, fashion, electronics, home essentials">
    <meta name="author" content="KryzonMart">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Social Tags -->
    @if (isset($ogTitle))
        <meta property="og:title" content="{{ $ogTitle }}">
    @endif
    @if (isset($ogDescription))
        <meta property="og:description" content="{{ $ogDescription }}">
    @endif
    @if (isset($ogImage))
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    @if (isset($ogUrl))
        <meta property="og:url" content="{{ $ogUrl }}">
    @endif

    <!-- Twitter Tags -->
    @if (isset($twitterTitle))
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $twitterTitle }}">
    @endif
    @if (isset($twitterDescription))
        <meta name="twitter:description" content="{{ $twitterDescription }}">
    @endif

    <title>
        @yield('title') - KryzonMart
    </title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('kryzonmart-favicon.svg') }}">

    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- KryzonMart Design System -->
    <link rel="stylesheet" href="{{ mix('/css/design-system.css') }}">

    <!-- Preload LCP image for hero -->
    @if (isset($preloadHero))
        <link rel="preload" href="{{ $preloadHero }}" as="image">
    @endif

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="font-primary antialiased">

<!-- ==========================================
   Flash Messages
   ========================================== -->
@if (session('status'))
    <div class="fixed top-4 right-4 z-50 px-6 py-3 rounded-md border shadow-md animate-in animate-in-from-right-0 balloon-up-from-right balloon-end-closed success-toast bg-success/10 text-success border-b-2 border-success/30 max-w-sm fade-out-5s">
        <span class="flex items-center gap-2">
            <i class="fas fa-check-circle size-4"></i>
            <span>{{ session('status') }}</span>
        </span>
    </div>
@endif

@if (session('error'))
    <div class="fixed top-4 right-4 z-50 px-6 py-3 rounded-md border shadow-md animate-in animate-in-from-right-0 balloon-up-from-right balloon-end-closed error-toast bg-error/10 text-error border-b-2 border-error/30 max-w-sm fade-out-5s">
        <span class="flex items-center gap-2">
            <i class="fas fa-exclamation-circle size-4"></i>
            <span>{{ session('error') }}</span>
        </span>
    </div>
@endif

<!-- ==========================================
   Header
   ========================================== -->
@inject('headerData', null)
@component('components.ui.header-sticky', [], [
    'auth' => auth()->check(),
    'wishlistCount' => optional(auth()->user())?->wishlist->count() ?? 0,
])

<!-- ==========================================
   Main Content
   ========================================== -->
<main>
    @yield('content')
</main>

<!-- ==========================================
   Footer
   ========================================== -->
<footer class="border-t border-border bg-surface/50">
    <div className="container-site py-16 sm:py-20">
        <div className="grid grid-cols-2 grid-cols-5 gap-12 sm:gap-16">
            <!-- Column 1: About -->
            <div>
                <h4 className="font-heading font-semibold text-text-primary mb-4">KryzonMart</h4>
                <p className="text-text-muted text-sm leading-relaxed">
                    Premium Indian ecommerce marketplace offering quality products across fashion,
                    electronics, home essentials and more. Fast delivery, COD, and easy returns.
                </p>
            </div>

            <!-- Column 2: Shop -->
            <div>
                <h4 className="font-heading font-semibold text-text-primary mb-4">Shop</h4>
                <ul className="space-y-2 text-text-muted text-sm">
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Men</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Women</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Kids</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Home</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Electronics</a></li>
                </ul>
            </div>

            <!-- Column 3: Help -->
            <div>
                <h4 className="font-heading font-semibold text-text-primary mb-4">Help</h4>
                <ul className="space-y-2 text-text-muted text-sm">
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Order Tracking</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Returns</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Refund Policy</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Delivery Info</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Payment Methods</a></li>
                </ul>
            </div>

            <!-- Column 4: Policies -->
            <div>
                <h4 className="font-heading font-semibold text-text-primary mb-4">Policies</h4>
                <ul className="space-y-2 text-text-muted text-sm">
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Terms of Service</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Privacy Policy</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Refund Policy</a></li>
                    <li><a href="#" className="hover:text-brand-ac transition-colors">Cookies</a></li>
                </ul>
            </div>

            <!-- Column 5: Contact -->
            <div>
                <h4 className="font-heading font-semibold text-text-primary mb-4">Contact</h4>
                <ul className="space-y-2 text-text-muted text-sm">
                    <li className="flex items-center gap-2">
                        <i class="fas fa-map-marker-alt size-3" aria-hidden="true"></i>
                        <span>123 Shopping Complex, Bangalore - 560001</span>
                    </li>
                    <li className="flex items-center gap-2">
                        <i class="fas fa-phone size-3" aria-hidden="true"></i>
                        <span>+91 98765 43210</span>
                    </li>
                    <li className="flex items-center gap-2">
                        <i class="fas fa-envelope size-3" aria-hidden="true"></i>
                        <span>contact@kryzonmart.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom footer -->
        <div className="mt-12 pt-8 border-t border-border text-center text-text-muted text-xs">
            <p>© 2024 KryzonMart. All rights reserved.</p>
            <div className="mt-2 flex justify-center gap-6">
                <a href="#" className="hover:text-brand-ac transition-colors" aria-label="Facebook">
                    <i class="fab fa-facebook-f size-4" aria-hidden="true"></i>
                </a>
                <a href="#" className="hover:text-brand-ac transition-colors" aria-label="Twitter">
                    <i class="fab fa-twitter size-4" aria-hidden="true"></i>
                </a>
                <a href="#" className="hover:text-brand-ac transition-colors" aria-label="Instagram">
                    <i class="fab fa-instagram size-4" aria-hidden="true"></i>
                </a>
                <a href="#" className="hover:text-brand-ac transition-colors" aria-label="YouTube">
                    <i class="fab fa-youtube size-4" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- ==========================================
   Back to Top Button
   ========================================== -->
<button backToTop className="fixed bottom-6 right-6 z-50 hidden sm:block rounded-full bg-brand-accent py-2 px-3 text-xs font-semibold text-brand-accent-foreground shadow-md hover:bg-brand-accent/90 transition-colors" aria-label="Back to top">
    ↑
</button>

<!-- ==========================================
   Scripts
   ========================================== -->
@stack('scripts')
@push('scripts')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script defer src="{{ mix('/js/app.js') }}"></script>
    <script defer>
        // Initialize any lazy-loaded components
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all focus-visible states
            const focusables = document.querySelectorAll('a[href], button, input, textarea, select, [tabindex]');
            focusables.forEach(el => {
                el.addEventListener('focus', function() {
                    this.classList.add('focus-visible');
                });
                el.addEventListener('blur', function() {
                    this.classList.remove('focus-visible');
                });
            });
        });
    </script>
    @stack('scripts')
@endpush
