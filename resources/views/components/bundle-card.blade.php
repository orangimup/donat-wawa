@php
    $isSoldOut = ($bundle['status'] ?? 'available') === 'unavailable';
    $badgeLabels = [
        'best_seller' => __('Best Seller'),
        'new' => __('New Menu'),
    ];
    $badgeLabel = $badgeLabels[$bundle['badge'] ?? null] ?? null;
@endphp

<article class="bundle-card {{ $isSoldOut ? 'is-soldout' : '' }}">
    <div class="bundle-card-media">
        @if($badgeLabel)
            <span class="bundle-badge">{{ $badgeLabel }}</span>
        @endif
        <img src="{{ $bundle['image'] }}" alt="{{ $bundle['name'] }}" loading="lazy">
    </div>
    <div class="bundle-card-body">
        <h3><a href="{{ route('product.show', $bundle['slug']) }}" class="bundle-card-link">{{ $bundle['name'] }}</a></h3>
        <p>{{ $bundle['description'] }}</p>

        @if(!empty($bundle['period_label']))
            <span class="bundle-period">{{ $bundle['period_label'] }}</span>
        @endif

        <div class="bundle-card-footer">
            <span class="price">{{ $bundle['price_formatted'] }}</span>

            @if($isSoldOut)
                <button type="button" class="btn-restock" disabled>{{ __('Sold Out') }}</button>
            @else
                <button type="button" class="btn-closed" data-when="closed" disabled>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    </svg>{{ __('Closed') }}
                </button>

                <div class="basket-qty-widget" data-when="open" data-slug="{{ $bundle['slug'] }}"
                    data-name="{{ $bundle['name'] }}" data-price="{{ $bundle['price'] }}"
                    data-image="{{ $bundle['image'] }}">

                    <button type="button" class="basket-decrement-btn"
                        aria-label="{{ __('Decrease :name', ['name' => $bundle['name']]) }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"></path>
                        </svg>
                    </button>
                    <span class="basket-qty-value">0</span>

                    <button type="button" class="plus-btn basket-add-btn"
                        aria-label="{{ __('Increase :name', ['name' => $bundle['name']]) }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14M5 12h14"></path>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    </div>
</article>