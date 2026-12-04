<?php

// AnnouncementBar Blade component
// Usage: <x-announcement-bar :items="$items" :onAction="fn($item) => ..." :closable="true" />

$items = data_get($__context ?? [], 'items', []);
$onAction = data_get($__context ?? [], 'onAction', null);
$closable = data_get($__context ?? [], 'closable', true);

$isClosed = Session::has('announcement_closed');

// Don't show if closed
if ($isClosed) {
    return; // or render empty
}
?>

@if (empty($items))
    @return;
@endif

?>

<!-- Announcement Bar -->
<div class="border-b border-border bg-background/95 backdrop-blur-sm">
    <div class="container-site max-w-7xl mx-auto flex items-center justify-between h-14 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-4 text-[10px] font-semibold uppercase tracking-[0.08em] text-text-muted">
            @foreach ($items as $item)
                <span>{{ $item['text'] }}</span>
                @if (!$loop->last())
                    <span class="mx-2">•</span>
                @endif
            @endforeach
        </div>

        @if ($closable)
        <button 
            type="button" 
            wire:click="closeAnnouncement"
            class="hidden sm:block text-[10px] font-semibold uppercase tracking-[0.1em] text-brand-accent hover:underline transition-colors"
            aria-label="Close announcement"
        >
            ✕
        </button>
        @endif
    </div>
</div>

<script>
    // Close announcement
    document.addEventListener('DOMContentLoaded', function() {
        const closeBtn = document.querySelector('button[aria-label="Close announcement"]');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                // Mark as closed in session
                // In Laravel, we can set a session variable
                // For now, just hide the bar
                const bar = closeBtn.closest('.border-b');
                if (bar) {
                    bar.style.display = 'none';
                }
            });
        }
    });
</script>