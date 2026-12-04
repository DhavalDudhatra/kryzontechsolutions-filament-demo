<?php

// HeaderSticky Blade component
// Accepts data from the parent view

$auth = data_get($__context ?? [], 'auth', auth()->check());
$wishlistCount = data_get($__context ?? [], 'wishlistCount', optional(auth()->user())?->wishlist->count() ?? 0);
$categories = data_get($__context ?? [], 'categories', []);
$products = data_get($__context ?? [], 'products', []);
$shipping = data_get($__context ?? [], 'shipping', (object)['free_threshold' => 500]);
$settings = data_get($__context ?? [], 'settings', (object)['default_no_image' => '/no-image.jpeg']);
$fallbackImage = $settings->default_no_image ?: '/no-image.jpeg';

// Build mega menu categories
$megaMenuCategories = [
    ['name' => 'Women', 'count' => 156, 'url' => route('products.index', ['category' => 1])],
    ['name' => 'Men', 'count' => 124, 'url' => route('products.index', ['category' => 2])],
    ['name' => 'Kids', 'count' => 89, 'url' => route('products.index', ['category' => 3])],
    ['name' => 'Home & Living', 'count' => 234, 'url' => route('products.index', ['category' => 4])],
    ['name' => 'Electronics', 'count' => 312, 'url' => route('products.index', ['category' => 5])],
    ['name' => 'Fashion', 'count' => 405, 'url' => route('products.index', ['category' => 6])],
    ['name' => 'Beauty', 'count' => 178, 'url' => route('products.index', ['category' => 7])],
    ['name' => 'Sports', 'count' => 97, 'url' => route('products.index', ['category' => 8])],
];

// Nav links
$navLinks = [
    ['label' => 'New arrivals', 'href' => route('products.index', ['sort' => 'newest'])],
    ['label' => 'Deals', 'href' => route('products.index')],
    ['label' => 'Support', 'href' => route('support.index')],
    ['label' => 'Contact', 'href' => route('contact.index')],
    ['label' => 'About', 'href' => route('about.index')],
];
?>

<!-- Announcement Bar -->
<div class="border-b border-border bg-background/95 backdrop-blur-sm">
    <div class="container-site max-w-7xl mx-auto flex items-center justify-between h-14 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-4 text-[10px] font-semibold uppercase tracking-[0.08em] text-muted">
            <span>{{ __('Free delivery on orders over {{ $freeThreshold }}') }}</span>
            <span class="mx-2">•</span>
            <span>{{ __('COD & UPI available') }}</span>
            <span class="mx-2">•</span>
            <span>{{ __('7-day returns, no questions asked') }}</span>
        </div>
        <button 
            wire:click="toggleAnnouncement" 
            class="hidden sm:block text-[10px] font-semibold uppercase tracking-[0.1em] text-brand-accent hover:underline transition-colors"
            aria-label="Close announcement"
        >
            ✕
        </button>
    </div>
</div>

<!-- Header with 2 rows -->
<header class="sticky top-0 z-30 border-b border-border bg-background/95 backdrop-blur-sm">

    <!-- Row 1: Logo + Search + Account -->
    <div class="border-b border-border bg-card/50 backdrop-blur-sm">
        <div class="container-site max-w-7xl mx-auto flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
            
            <!-- Left: Logo -->
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="shrink-0" aria-label="KryzonMart home">
                    <x-brand-mark :compact="true" />
                </a>

                <!-- Desktop Search -->
                <div class="hidden min-w-0 flex-1 lg:block">
                    {!! Form::search('desktop-search-row1', ['placeholder' => 'Search products, brands, categories', 'class' => 'flex h-8 items-center gap-2 rounded-md border border-input bg-input px-3']) !!}
                </div>
            </div>

            <!-- Center: Wishlist + Cart -->
            <div class="flex items-center gap-2">
                <!-- Wishlist -->
                <a href="{{ route('wishlist.index') }}" aria-label="Wishlist, {{ $wishlistCount }} items" class="relative flex h-9 items-center justify-center rounded-md border border-input bg-card px-2.5 py-1.5 text-text-muted hover:bg-muted transition-colors sm:gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35zM12 2L2 7.5l5.66 3.44L8.34 12.44l2.33 2.89L12 22l7.77-4.11L15.66 12.44l5.66-3.44L12 2z"/></svg>
                    @if ($wishlistCount > 0)
                        <span class="absolute right-1 top-1 min-w-3.5 rounded-full bg-accent px-1 text-[9px] font-bold leading-4 text-accent-foreground">{{ $wishlistCount }}</span>
                    @endif
                </a>

                <!-- Cart -->
                <button 
                    type="button" 
                    wire:click="openCart"
                    aria-label="Cart, {{ $count }} items"
                    class="relative flex h-9 items-center justify-center rounded-md border border-input bg-card px-2.5 py-1.5 text-text-muted hover:bg-muted transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23 7l-5-5a5 5 0 0 0-7 0l-5 5H2a1 1 0 0 0 0 2h3v2h3v-2h3a1 1 0 0 0 0-2h-2.3l1.7 12a1 1 0 0 0 1.6.9h4.6l1.6-.9a1 1 0 0 0 .3-1.8zM4 10.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zM16 10.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                    @if ($count > 0)
                        <span class="absolute right-1 top-1 min-w-3.5 rounded-full bg-accent px-1 text-[9px] font-bold leading-4 text-accent-foreground">{{ $count }}</span>
                    @endif
                </button>
            </div>

            <!-- Right: Account -->
            @if ($auth)
            <div class="flex items-center gap-2">
                <div class="relative">
                    <button 
                        type="button" 
                        aria-label="Account menu"
                        class="relative flex h-9 items-center justify-center rounded-md border border-input bg-card px-2.5 py-1.5 text-text-muted hover:bg-muted">
                        <span class="flex h-7 items-center justify-center rounded-md bg-surface text-xs font-semibold text-accent-foreground">
                            {{ substr($auth->name ?? 'U', 0, 1) }}
                        </span>
                    </button>
                    <div class="absolute right-0 w-44 mt-2 rounded-md border border-border bg-card p-4 shadow-sm">
                        <a href="{{ route('profile.index') }}" class="block text-sm text-primary hover:text-brand-ac mb-2">Profile</a>
                        <a href="{{ route('orders.index') }}" class="block text-sm text-primary hover:text-brand-ac mb-2">Orders</a>
                        <a href="{{ route('wishlist.index') }}" class="block text-sm text-primary hover:text-brand-ac mb-2">Wishlist</a>
                        <a href="{{ route('addresses.index') }}" class="block text-sm text-primary hover:text-brand-ac mb-2">Addresses</a>
                        <hr class="my-2 border-border">
                        <form wire:submit="logout" class="block">
                            @csrf
                            <button type="submit" class="w-full text-sm text-error hover:text-error">Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
            @else
            <a href="{{ route('login') }}" class="hidden h-9 items-center rounded-md bg-accent px-3 text-xs font-semibold text-accent-foreground transition-colors hover:bg-accent/90">
                Sign in
            </a>
            @endif
        </div>
    </div>

    <!-- Row 2: Main navigation -->
    <div class="container-site max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 sm:gap-3">
            
            <!-- Categories button with mega menu -->
            <div class="relative">
                <button 
                    type="button" 
                    aria-expanded="false"
                    aria-controls="mega-menu"
                    wire:click="toggleMegaMenu"
                    class="flex h-10 items-center gap-2 rounded-md border border-input px-3 text-xs font-semibold text-primary hover:text-accent transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><rect x="7" y="7" width="10" height="10"/></svg>
                    Categories
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                </button>

                @if ($isMegaMenuOpen)
                <div id="mega-menu" class="absolute left-0 top-full z-40 w-[640px] rounded-md border border-border bg-card p-4 shadow-sm max-h-[calc(100vh_120px)] overflow-y-auto">
                    <div class="grid grid-cols-[1fr_220px] gap-4">
                        <div>
                            <p className="text-[10px] font-semibold uppercase tracking-[0.08em] text-muted">Featured</p>
                            @if ($featuredProduct)
                            <a href="{{ route('products.show', $featuredProduct->id) }}" class="group block">
                                <div className="k-cut overflow-hidden rounded-sm border border-border bg-surface">
                                    <img src="{{ $featuredProduct->image || $fallbackImage }}" alt="{{ $featuredProduct->name }}" loading="lazy" decoding="async" className="aspect-[4/5] w-full object-cover transition-transform duration-300 group-hover:scale-105" />
                                </div>
                                <p className="mt-2 line-clamp-2 font-heading text-sm font-medium text-primary group-hover:text-primary">{{ $featuredProduct->name }}</p>
                                <p className="text-sm font-semibold tabular-nums text-primary">{{ number_format($featuredProduct->price) }}</p>
                            </a>
                            @else
                            <a href="{{ route('products.index') }}" class="text-sm text-muted hover:text-primary">See all products</a>
                            @endif
                        </div>
                        <div>
                            <p className="mb-2 text-[10px] font-semibold uppercase tracking-[0.08em] text-muted">Categories</p>
                            <ul className="grid grid-cols-2 gap-x-4 gap-y-1">
                                @foreach ($megaMenuCategories as $cat)
                                <li>
                                    <a href="{{ $cat['url'] }}" onClick="closeMegaMenu()" class="block rounded-sm px-2 py-1.5 text-xs text-primary hover:bg-muted hover:text-primary">
                                        {{ $cat['name'] }} <span className="font-normal">({$cat['count']})</span>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('categories.index') }}" class="mt-3 inline-block text-xs font-semibold text-accent hover:underline">Browse all categories</a>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Nav tabs -->
            <div class="flex items-center gap-1 sm:gap-2">
                @foreach ($navLinks as $link)
                <a href="{{ $link['href'] }}" class="flex h-9 items-center gap-1 rounded-md border border-input px-2.5 py-1.5 text-xs font-semibold text-primary hover:bg-accent/5 hover:text-accent transition-colors">
                    {{ $link['label'] }}
                </a>
                @endforeach
                <a href="{{ route('faqs.index') }}" class="flex h-9 items-center gap-1 rounded-md border border-input px-2.5 py-1.5 text-xs font-semibold text-primary hover:bg-accent/5 hover:text-accent transition-colors">FAQs</a>
            </div>

        </div>
    </div>
</header>

<!-- Mobile hamburger drawer -->
@if ($isMenuOpen)
<div class="fixed inset-0 z-50 bg-background lg:hidden">
    <div class="flex h-[66px] items-center justify-between border-b border-border px-4">
        <a href="{{ route('home') }}" wire:click="closeMenu" aria-label="KryzonMart home">
            <x-brand-mark :compact="true" />
        </a>
        <button type="button" wire:click="closeMenu" aria-label="Close menu" class="flex size-10 items-center justify-center rounded-md hover:bg-surface-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
    </div>
    <div class="h-[calc(100dvh-66px)] overflow-y-auto px-4 py-4">
        <!-- Search -->
        {!! Form::search('drawer-search', ['placeholder' => 'Search products, brands, categories', 'class' => 'flex h-10 w-full items-center rounded-md border border-border bg-card']) !!}
        
        <!-- Shop -->
        <p className="mb-2 text-[10px] font-semibold uppercase tracking-[0.1em] text-muted">Shop</p>
        <nav aria-label="Mobile navigation" className="mb-5 grid gap-1">
            @foreach ($navLinks as $link)
            <a href="{{ $link['href'] }}" wire:click="closeMenu" class="rounded-md px-2 py-2 text-sm hover:bg-surface-secondary">{{ $link['label'] }}</a>
            @endforeach
            <a href="{{ route('categories.index') }}" wire:click="closeMenu" class="rounded-md px-2 py-2 text-sm hover:bg-surface-secondary">All categories</a>
        </nav>

        <!-- Account -->
        <p className="mb-2 text-[10px] font-semibold uppercase tracking-[0.1em] text-muted">Account</p>
        <nav aria-label="Account navigation" className="grid gap-1">
            @if ($auth)
            @foreach ([
                ['label' => 'My account', 'href' => route('profile.index')],
                ['label' => 'Orders', 'href' => route('orders.index')],
                ['label' => 'Wishlist', 'href' => route('wishlist.index')],
                ['label' => 'Addresses', 'href' => route('addresses.index')],
            ] as $item)
            <a href="{{ $item['href'] }}" wire:click="closeMenu" class="rounded-md px-2 py-2 text-sm hover:bg-surface-secondary">{{ $item['label'] }}</a>
            @endforeach
            <a href="#" wire:click="logout" class="rounded-md px-2 py-2 text-left text-sm hover:bg-surface-secondary">Sign out</a>
            @else
            <a href="{{ route('login') }}" wire:click="closeMenu" class="rounded-md px-2 py-2 text-sm hover:bg-surface-secondary">Sign in</a>
            <a href="{{ route('register') }}" wire:click="closeMenu" class="rounded-md px-2 py-2 text-sm hover:bg-surface-secondary">Create account</a>
            @endif
        </nav>

        <!-- Trust info -->
        <div className="mt-6 border-t border-border pt-4 text-xs text-muted">
            <span className="inline-flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2 12l10-5 10 5-10 5ZM2 2l20 8V22Z"/></svg> Free delivery over {{ number_format($shipping->free_threshold) }}</span>
            <span className="inline-flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg> 7-day returns</span>
            <span className="inline-flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Secure checkout</span>
        </div>
    </div>
</div>
@endif

<!-- Bottom nav for mobile -->
@if (Request::is('*/mobile*') || Str::is('*mobile*', request()->path()))
<div class="fixed inset-x-0 bottom-0 z-40 grid h-[calc(3.5rem+env(safe-area-inset-bottom))] grid-cols-4 border-t border-border bg-card pb-[env(safe-area-inset-bottom)] lg:hidden">
    <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-0.5 text-[9px] text-muted hover:text-accent">
        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2L4 7l8 5 8-5-8-5z"/></svg>Home
    </a>
    <a href="{{ route('categories.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-[9px] text-muted hover:text-accent">
        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><rect x="7" y="7" width="10" height="10"/></svg>Categories
    </a>
    <button type="button" wire:click="openCart" class="relative flex flex-col items-center justify-center gap-0.5 text-[9px] text-muted hover:text-accent">
        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23 7l-5-5a5 5 0 0 0-7 0l-5 5H2a1 1 0 0 0 0 2h3v2h3v-2h3a1 1 0 0 0 0-2h-2.3l1.7 12a1 1 0 0 0 1.6.9h4.6l1.6-.9a1 1 0 0 0 .3-1.8zM4 10.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zM16 10.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
        @if ($count > 0)
            <span className="absolute right-[22%] top-1 min-w-3.5 rounded-full bg-accent px-1 text-[8px] font-bold leading-4 text-accent-foreground">{{ $count }}</span>
        @endif
        Cart
    </button>
    <a href="{{ $auth ? route('profile.index') : route('login') }}" class="flex flex-col items-center justify-center gap-0.5 text-[9px] text-muted hover:text-accent">
        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 21v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2"/>M2 9l10 10"/>M2 15l10 10"/>M12 2v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/></svg>Account
    </a>
</div>
@endif

<!-- Cart Drawer -->
<x-cart-drawer />

<script>
    // Initialize header interactions
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle
        const menuBtn = document.querySelector('button[aria-label="Open menu"]');
        const mobileMenu = document.querySelector('fixed inset-0');
        const closeBtn = document.querySelector('button[aria-label="Close menu"]');
        
        if (menuBtn) {
            menuBtn.addEventListener('click', function() {
                document.body.classList.add('overflow-hidden');
            });
        }
        
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                document.body.classList.remove('overflow-hidden');
            });
        }
    });
</script>