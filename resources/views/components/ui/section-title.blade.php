<?php

// SectionTitle Blade component
// Usage: <x-section-title eyebrow="Eyebrow" title="Main Title" description="Optional description" />
// Usage: <x-section-title title="Main Title" /> (no eyebrow/description)

$title = data_get($__context ?? [], 'title', 'Title');
$eyebrow = data_get($__context ?? [], 'eyebrow', null);
$description = data_get($__context ?? [], 'description', null);
$viewAllHref = data_get($__context ?? [], 'viewAllHref', null);
$viewAllText = data_get($__context ?? [], 'viewAllText', __('View all'));
$class = data_get($__context ?? [], 'class', '');

// Build the component HTML
$html = '<div>';

if ($eyebrow) {
    $html .= '<p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-brand-accent mb-2">' . $eyebrow . '</p>';
}

$html .= '<' . ($description ? 'h2' : 'h1') . ' class="font-heading ' . ($description ? 'text-[28px]' : 'text-[40px]') . ' font-semibold ' . ($description ? 'leading-[1.15]' : 'leading-[1.08]') . ' tracking-[-0.01em] text-text-primary mb-' . ($description ? '3' : '4') . '">' . $title . '</' . ($description ? 'h2' : 'h1') . '>';

if ($description) {
    $html .= '<p class="mt-2 text-text-secondary text-sm leading-relaxed">' . $description . '</p>';
}

if ($viewAllHref) {
    $html .= '<div class="mt-4">';
    $html .= '<a href="' . $viewAllHref . '" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-accent hover:underline transition-colors">';
    $html .= $viewAllText;
    $html .= '<svg xmlns="http://www.w3.org/2000/svg" class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
    $html .= '</a>';
    $html .= '</div>';
}

$html .= '</div>';

echo $html;