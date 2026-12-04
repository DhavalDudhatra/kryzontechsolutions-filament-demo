<?php

// Footer Blade component
// Usage: <x-footer /> or with custom data

$columns = data_get($__context ?? [], 'columns', [
    ['title' => 'About', 'links' => [
        ['label' => 'Our Story'],
        ['label' => 'Careers'],
        ['label' => 'Press'],
    ]],
    ['title' => 'Shop', 'links' => [
        ['label' => 'Men'],
        ['label' => 'Women'],
        ['label' => 'Kids'],
        ['label' => 'Home'],
        ['label' => 'Electronics'],
    ]],
    ['title' => 'Help', 'links' => [
        ['label' => 'Order Tracking'],
        ['label' => 'Returns'],
        ['label' => 'Refund Policy'],
        ['label' => 'Delivery Info'],
    ]],
    ['title' => 'Policies', 'links' => [
        ['label' => 'Terms of Service'],
        ['label' => 'Privacy Policy'],
        ['label' => 'Refund Policy'],
        ['label' => 'Cookies'],
    ]],
    ['title' => 'Contact', 'links' => [
        ['label' => '123 Shopping Complex, Bangalore - 560001'],
        ['label' => '+91 98765 43210'],
        ['label' => 'contact@kryzonmart.com'],
    ]],
]);

$socialLinks = data_get($__context ?? [], 'socialLinks', [
    ['network' => 'facebook', 'url' => '#'],
    ['network' => 'twitter', 'url' => '#'],
    ['network' => 'instagram', 'url' => '#'],
    ['network' => 'youtube', 'url' => '#'],
]);
?>

<!-- Footer -->
<footer class="border-t border-border bg-surface/50">
    <div class="container-site py-16 sm:py-20">
        <div class="grid grid-cols-2 grid-cols-5 gap-12 sm:gap-16 max-w-1320px mx-auto">

            <!-- Column 1: About -->
            <div>
                <h4 class="font-heading font-semibold text-text-primary mb-4">KryzonMart</h4>
                <p class="text-text-muted text-sm leading-relaxed">
                    Premium Indian ecommerce marketplace offering quality products across fashion,
                    electronics, home essentials and more. Fast delivery, COD, and easy returns.
                </p>
            </div>

            <!-- Column 2: Shop -->
            <div>
                <h4 class="font-heading font-semibold text-text-primary mb-4">Shop</h4>
                <ul class="space-y-2 text-text-muted text-sm">
                    @foreach ($columns[1]['links'] as $link)
                    <li><a href="#" class="hover:text-brand-ac transition-colors">{{ $link }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Column 3: Help -->
            <div>
                <h4 class="font-heading font-semibold text-text-primary mb-4">Help</h4>
                <ul class="space-y-2 text-text-muted text-sm">
                    @foreach ($columns[2]['links'] as $link)
                    <li><a href="#" class="hover:text-brand-ac transition-colors">{{ $link }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Column 4: Policies -->
            <div>
                <h4 class="font-heading font-semibold text-text-primary mb-4">Policies</h4>
                <ul class="space-y-2 text-text-muted text-sm">
                    @foreach ($columns[3]['links'] as $link)
                    <li><a href="#" class="hover:text-brand-ac transition-colors">{{ $link }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Column 5: Contact -->
            <div>
                <h4 class="font-heading font-semibold text-text-primary mb-4">Contact</h4>
                <ul class="space-y-2 text-text-muted text-sm">
                    @foreach ($columns[4]['links'] as $link)
                    <li class="flex items-center gap-2">
                        <span class="size-3 mr-1">•</span>
                        <span>{{ $link }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom footer -->
    <div class="mt-12 pt-8 border-t border-border text-center text-text-muted text-xs">
        <p>© 2024 KryzonMart. All rights reserved.</p>
        <div class="mt-2 flex justify-center gap-6">
            @foreach ($socialLinks as $social)
            <a href="{{ $social['url'] }}" class="hover:text-brand-ac transition-colors" aria-label="{{ ucfirst($social['network']) }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16 8v8l-8-2-8 2V8l8-2m4 4l.5-2 1.5 2 1.5-2.3L20 8.75l-.5-2.2L8.5 3.25 2 12l8.5 8.75m0 0l.5 2.2L5.5 12l-.5 2.3 1.5 2.3L5 17.25l-.5-2.2L2 8.75l8.5-8.75Z"/></svg>
            </a>
            @endforeach
        </div>
    </div>
</footer>