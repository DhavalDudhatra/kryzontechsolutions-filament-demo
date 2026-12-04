<?php

// ProductCard Blade component
// Usage: <x-product-card :product="$product" :onAddToCart="fn($id) => ..." />

$product = data_get($__context ?? [], 'product', null);
$onAddToCart = data_get($__context ?? [], 'onAddToCart', null);
$onWishlistToggle = data_get($__context ?? [], 'onWishlistToggle', null);
$wishlisted = data_get($__context ?? [], 'wishlisted', false);
$showQuickView = data_get($__context ?? [], 'showQuickView', false);

// Extract product data
$id = $product->id ?? null;
$name = $product->name ?? '';
$price = $product->price ?? 0;
$compareAtPrice = $product->compare_at_price ?? null;
$image = $product->image ?? null;
$category = $product->category ?? null;
$rating = $product->rating ?? null;
$reviewsCount = $product->reviews_count ?? null;
$badge = $product->badge ?? null;
$inStock = $product->in_stock ?? ($product->stock_quantity ?? 0) > 0;
$stockQuantity = $product->stock_quantity ?? $product->stock ?? 0;
$shortDescription = $product->short_description ?? '';
$imagePath = $image ?? '/no-image.jpeg';

// Determine if there's a compare-at price
$hasCompare = $compareAtPrice !== null && $compareAtPrice > $price;

// Calculate discount
$discountPercent = $hasCompare && $compareAtPrice ? round((1 - $price / $compareAtPrice) * 100) : 0;

// Format prices
$formattedPrice = number_format($price);
$formattedCompareAt = $compareAtPrice ? number_format($compareAtPrice) : '';
$discountBadge = $discountPercent > 0 ? $discountPercent . '% off' : '';
?>

<!-- Product Card -->
<article class="group flex flex-col h-full overflow-hidden rounded-md border border-border bg-card transition-[box-shadow,border-color] duration-200 hover:border-brand-accent hover:shadow-md focus-within:border-brand-accent focus-within:shadow-md">

    <!-- Image section -->
    <div class="relative group-hover:opacity-90 transition-opacity">
        <img 
            src="{{ $imagePath }}" 
            alt="{{ $name }}" 
            loading="lazy" 
            decoding="async"
            class="relative w-full h-48 object-cover transition-transform duration-300 ease-out group-hover:opacity-100"
            style="aspect-ratio: 4 / 5;"
        />

        <!-- Badge -->
        @if ($badge)
        <span class="absolute left-2 top-2 z-10 rounded-sm border border-brand-accent/20 bg-brand-accent/10 px-2 py-1 text-[9px] font-semibold uppercase tracking-[0.06em] text-brand-accent">
            {{ $badge }}
        </span>
        @endif

        <!-- Stock hint -->
        @if (!$inStock)
        <span class="absolute bottom-2 left-2 z-10 rounded-sm border border-surface-secondary bg-surface-secondary/90 px-2 py-1 text-[9px] font-semibold text-text-muted">
            Only {{ $stockQuantity }} left
        </span>
        @endif

        <!-- Wishlist heart -->
        <button 
            type="button" 
            wire:click="toggleWishlist({{ $id }})"
            aria-label="@if($wishlisted) Remove from wishlist @else Add to wishlist @endif"
            aria-pressed="@if($wishlisted) true @else false @endif"
            class="absolute top-2 right-2 z-10 flex size-7 items-center justify-center rounded-sm border border-border/80 bg-card/90 text-text-muted transition-colors hover:bg-card focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
            style="top: 1rem; right: 1rem">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 {{ $wishlisted ? 'text-brand-accent' : 'text-text-muted' }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35zM12 2L2 7.5l5.66 3.44L8.34 12.44l2.33 2.89L12 22l7.77-4.11L15.66 12.44l5.66-3.44L12 2z"/></svg>
        </button>

        <!-- Quick view on hover -->
        @if ($showQuickView)
        <div class="absolute bottom-2 left-0 right-0 p-2 text-center opacity-0 group-hover:opacity-100 transition-opacity">
            <a href="{{ route('products.show', $id) }}" class="inline-flex h-8 w-full items-center justify-center rounded-md bg-brand-primary px-3 text-xs font-semibold text-background transition-colors hover:bg-brand-accent">
                Quick View
                <svg xmlns="http://www.w3.org/2000/svg" class="size-3 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
            </a>
        </div>
        @endif
    </div>

    <!-- Content -->
    <div class="p-3 pt-2 flex-1 flex flex-col">

        <!-- Category -->
        @if ($category)
        <p class="text-[9px] font-semibold uppercase tracking-[0.06em] text-text-muted mb-1">
            {{ $category }}
        </p>
        @endif

        <!-- Product name - max 2 lines -->
        <a 
            href="{{ route('products.show', $id) }}" 
            class="mt-1.5 line-clamp-2 font-heading text-[13px] font-medium leading-[1.3] text-text-primary transition-colors hover:text-brand-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
            {{ $name }}
        </a>

        <!-- Rating + reviews -->
        @if (is_numeric($rating) && $rating > 0)
        <div class="mt-1.5 flex items-center gap-1 text-[9px] text-text-muted">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-3 fill-warning text-warning" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <span class="font-medium text-text-primary">{{ $rating.toFixed(1) }}</span>
            @if ($reviewsCount && $reviewsCount > 0)
            <span class="ml-1 text-[9px] text-text-muted">({{ $reviewsCount }})</span>
            @endif
        </div>
        @endif

        <!-- Price row -->
        <div class="mt-2 flex flex-wrap items-baseline gap-1.5">
            <span class="font-heading text-lg font-semibold tracking-[-0.01em] text-text-primary">
                {{ $formattedPrice }}
            </span>
            @if ($hasCompare)
            <span class="text-[10px] text-text-muted line-through">
                {{ $formattedCompareAt }}
            </span>
            @endif
            @if ($discountPercent > 0)
            <span class="text-[10px] font-semibold text-brand-success">{{ $discountBadge }}</span>
            @endif
        </div>

        <!-- Add to cart / Out of stock -->
        <div class="mt-auto pt-2">
            @if ($inStock)
            <a 
                href="#" 
                wire:click="addToCart({{ $id }})"
                class="flex h-8 w-full items-center justify-center rounded-md bg-brand-primary px-3 text-xs font-semibold text-background transition-colors hover:bg-brand-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring disabled:cursor-not-allowed disabled:opacity-60">
                @if (session('adding_to_cart'))
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg> Added
                @else
                    Add to cart
                @endif
            </a>
            @else
            <button 
                type="button" 
                class="flex h-8 w-full items-center justify-center rounded-md border border-border bg-transparent px-3 text-xs font-semibold text-text-muted transition-colors hover:bg-surface focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 9-7h-9l-1-8h9z"/><circle cx="12" cy="13" r="4"/><path d="M12 18h.01"/></svg> Notify me
            </button>
            @endif
        </div>
    </div>
</article>

<script>
    // Product card interactions
    document.addEventListener('DOMContentLoaded', function() {
        // Wishlist toggle
        const wishlistButtons = document.querySelectorAll('button[aria-label*="wishlist"]');
        wishlistButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                // Toggle visual state
                const heart = this.querySelector('i');
                if (heart) {
                    heart.style.color = heart.style.color === 'var(--km-brand-accent)' ? '' : 'var(--km-brand-accent)';
                }
            });
        });

        // Add to cart
        const cartButtons = document.querySelectorAll('a[wire\\:click*="addToCart"]');
        cartButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                // Show loading state
                this.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="size-3 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 12l4 4l4-4"/></svg> Adding...';
                // Reset after 2 seconds
                setTimeout(() => {
                    this.innerHTML = this.dataset.originalText || 'Add to cart';
                }, 2000);
            });
        });
    });
</script>