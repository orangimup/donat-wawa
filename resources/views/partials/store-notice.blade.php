@php
    $sbTitle = $storeStatus['title'] ?? null;
    $sbDetail = $storeStatus['detail'] ?? null;
    $sbTone = $storeStatus['tone'] ?? null;
@endphp

<div class="store-banner" data-store-banner data-tone="{{ $sbTone }}" role="status" aria-live="polite"
    @if (! $sbTitle) hidden @endif>
    <span class="store-banner-icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M12 7v5l3 2"></path>
        </svg>
    </span>

    <div class="store-banner-body">
        <strong class="store-banner-title" data-sb="title">{{ $sbTitle }}</strong>
        <p class="store-banner-detail" data-sb="detail">{{ $sbDetail }}</p>
    </div>

    <span class="store-banner-chip" data-sb="chip" hidden></span>
</div>
