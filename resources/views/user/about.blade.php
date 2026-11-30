@extends('layouts.app')

@section('title', 'Donat Wawa - About')

@push('styles')
    @vite('resources/css/about.css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')

    <section class="about-hero">
        <div class="container-ww about-hero-grid">
            <div class="about-hero-text">
                <span class="about-badge">{{ __('Official Store') }}</span>
                <h1>{{ __('Visit Our Store') }}</h1>
                <p>{{ __('Enjoy the warmth of our authentic potato donuts straight from the kitchen. A cozy place to share laughter and sweetness with the ones you love.') }}</p>
            </div>
            <div class="about-hero-image">
                <img src="{{ asset('assets/images/about-store.png') }}" alt="{{ __('Donat Wawa Store') }}">
            </div>
        </div>
    </section>

    <section class="section about-location-section">
        <div class="container-ww">
            <div class="location-card">
                <div class="location-info">
                    <h2>{{ __('Location Details') }}</h2>

                    <div class="location-list">
                        <div class="location-item">
                            <span class="location-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </span>
                            <div>
                                <p class="location-label">{{ __('Full Address') }}</p>
                                <p class="location-value">Jl. Pahlawan No. 339, Balearjosari, Malang</p>
                            </div>
                        </div>

                        <div class="location-item">
                            <span class="location-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 7v5l3 3"></path>
                                </svg>
                            </span>
                            <div>
                                <p class="location-label">{{ __('Operating Hours') }}</p>
                                <p class="location-value">{!! __('Open Daily: :open - :close WIB', ['open' => '<span data-store-hours="open">' . e($storeStatus['hours']['open'] ?? '09.00') . '</span>', 'close' => '<span data-store-hours="close">' . e($storeStatus['hours']['close'] ?? '21.00') . '</span>']) !!}</p>
                            </div>
                        </div>

                        <div class="location-item">
                            <span class="location-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 7h11v9H3z"></path>
                                    <path d="M14 10h4l3 3v3h-7z"></path>
                                    <circle cx="7" cy="18" r="1.8"></circle>
                                    <circle cx="17" cy="18" r="1.8"></circle>
                                </svg>
                            </span>
                            <div>
                                <p class="location-label">{{ __('Delivery Area') }}</p>
                                <p class="location-value">Kota Malang &amp; Singosari</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="location-map">
                    <div id="store-map" data-name="Donat Wawa Store"
                        data-address="Jl. Pahlawan No. 339, Balearjosari, Kec. Blimbing, Kota Malang, Jawa Timur 65126"
                        data-lat="-7.926559324446892" data-lng="112.65646351745289">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section about-advantages-section">
        <div class="container-ww">
            <div class="section-heading">
                <h2>{{ __('Why Donat Wawa?') }}</h2>
                <p>{{ __('Three small reasons our customers keep coming back.') }}</p>
            </div>

            <div class="advantage-grid">
                <div class="advantage-card">
                    <span class="advantage-number" aria-hidden="true">01</span>
                    <span class="advantage-icon"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3c-1 1.2-1 2.3 0 3.5S9 8.8 8 10"></path><path d="M12 3c-1 1.2-1 2.3 0 3.5S13 8.8 12 10"></path><path d="M16 3c-1 1.2-1 2.3 0 3.5S17 8.8 16 10"></path><path d="M4 13h16a0 0 0 0 1 0 0 8 8 0 0 1-8 7 8 8 0 0 1-8-7z"></path></svg></span>
                    <h3>{{ __('Freshly Made Every Day') }}</h3>
                    <p>{{ __('Our donuts are made fresh in the kitchen daily, so every bite is soft and still warm with flavor.') }}</p>
                    <span class="advantage-tag">{{ __('Fresh Daily') }}</span>
                </div>
                <div class="advantage-card">
                    <span class="advantage-number" aria-hidden="true">02</span>
                    <span class="advantage-icon"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 18a4 4 0 0 1-.6-7.95A5.5 5.5 0 0 1 17 8.5a4.75 4.75 0 0 1 .5 9.5z"></path><path d="M9 14.5h.01"></path><path d="M13 14.5h.01"></path></svg></span>
                    <h3>{{ __('Soft Potato Dough') }}</h3>
                    <p>{{ __('Our signature potato dough gives a fluffy, tender texture that stays soft longer.') }}</p>
                    <span class="advantage-tag">{{ __('Signature Recipe') }}</span>
                </div>
                <div class="advantage-card">
                    <span class="advantage-number" aria-hidden="true">03</span>
                    <span class="advantage-icon"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v9H3z"></path><path d="M14 10h4l3 3v3h-7z"></path><circle cx="7" cy="18" r="1.8"></circle><circle cx="17" cy="18" r="1.8"></circle></svg></span>
                    <h3>{{ __('Delivered With Care') }}</h3>
                    <p>{{ __('We deliver around Kota Malang and Singosari, and you can request a refund if something is not right.') }}</p>
                    <span class="advantage-tag">Malang &amp; Singosari</span>
                </div>
            </div>
        </div>
    </section>


    @php
        $hours = fn (string $key, string $fallback) => '<span data-store-hours="' . $key . '">' . e($storeStatus['hours'][$key] ?? $fallback) . '</span>';

        $faqs = [
            [
                'q' => __('What are the ordering hours?'),
                'a' => __('We take orders every day from :open to :close WIB. Orders placed before closing can still be paid within their payment window.', [
                    'open' => $hours('open', '09.00'),
                    'close' => $hours('close', '21.00'),
                ]),
            ],
            [
                'q' => __('Which areas do you deliver to?'),
                'a' => e(__('We deliver around Kota Malang and parts of Singosari. Choose your city, district, and village at checkout to see if we reach you. The delivery fee is a flat rate per village and appears in your order summary.')),
            ],
            [
                'q' => __('How do I place an order?'),
                'a' => e(__('Pick your favorite donuts from the Menu page, add them to your basket, then choose your delivery area and pay at checkout. You need to be signed in to complete an order.')),
            ],
            [
                'q' => __('What payment methods are available?'),
                'a' => e(__('You can pay with GoPay, DANA, OVO, ShopeePay, BCA virtual account, or Mandiri bill payment. Payment must be completed within :minutes minutes after checkout.', [
                    'minutes' => config('midtrans.expiry_minutes', 60),
                ])),
            ],
            [
                'q' => __('How can I track my order?'),
                'a' => e(__('Open My Orders in your account to see the latest status, and keep an eye on the notification bell for updates.')),
            ],
            [
                'q' => __('Can I get a refund?'),
                'a' => e(__('Yes. If there is a problem with a completed order, you can request a refund from your order history within :hours hours after the order is completed. Attach a photo as evidence and our team will review it.', [
                    'hours' => \App\Services\RefundService::CUSTOMER_WINDOW_HOURS,
                ])),
            ],
        ];
    @endphp

    @php
        $whatsapp = preg_replace('/\D+/', '', (string) config('shop.whatsapp'));
    @endphp

    <section class="section about-faq-section">
        <div class="container-ww">
            <div class="faq-card">
                <div class="faq-side">
                    <div>
                        <span class="faq-badge">FAQ</span>
                        <h2>{{ __('Frequently Asked Questions') }}</h2>
                    </div>

                    <div class="faq-help">
                        <h3>{{ __('Still have a question?') }}</h3>
                        <p>{{ __("Chat with us and we'll get back to you as soon as we can.") }}</p>
                        @if ($whatsapp !== '')
                            <a href="https://wa.me/{{ $whatsapp }}" class="faq-help-btn" target="_blank" rel="noopener">
                                {{ __('Contact Us via WhatsApp') }}
                            </a>
                        @endif
                    </div>
                </div>

                <div class="faq-list">
                    @foreach ($faqs as $i => $faq)
                        <div class="faq-item {{ $i === 0 ? 'is-open' : '' }}">
                            <button type="button" class="faq-question" id="faq-q-{{ $i }}"
                                aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="faq-a-{{ $i }}">
                                <span class="faq-number" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                                <span class="faq-question-text">{{ $faq['q'] }}</span>
                                <span class="faq-toggle" aria-hidden="true"></span>
                            </button>
                            <div class="faq-answer" id="faq-a-{{ $i }}" role="region" aria-labelledby="faq-q-{{ $i }}">
                                <div class="faq-answer-inner">
                                    <p>{!! $faq['a'] !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section about-gallery-section">
        <div class="container-ww">
            <div class="section-heading">
                <h2>{{ __("Customer's Favorite Corner") }}</h2>
                <p>{{ __('Discover the comfort in every corner of our store.') }}</p>
            </div>
            <div class="about-gallery-grid">
                @foreach($gallery as $photo)
                    <div class="about-gallery-item">
                        <img src="{{ $photo }}" alt="{{ __('Donat Wawa store corner') }}">
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const items = document.querySelectorAll('.faq-item');

            items.forEach(function (item) {
                item.querySelector('.faq-question').addEventListener('click', function () {
                    const open = !item.classList.contains('is-open');

                    items.forEach(function (other) {
                        other.classList.remove('is-open');
                        other.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                    });

                    if (open) {
                        item.classList.add('is-open');
                        this.setAttribute('aria-expanded', 'true');
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapEl = document.getElementById('store-map');
            if (!mapEl) return;

            const storeName = mapEl.dataset.name || 'Donat Wawa Store';
            const address = mapEl.dataset.address || '';
            const fallbackLat = parseFloat(mapEl.dataset.lat) || -7.926559324446892;
            const fallbackLng = parseFloat(mapEl.dataset.lng) || 112.65646351745289;

            const map = L.map('store-map', { scrollWheelZoom: false })
                .setView([fallbackLat, fallbackLng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);

            function addMarker(lat, lng) {
                const directionsUrl = `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`;

                const popupHtml = `
                <div class="store-popup">
                    <div class="store-popup-header">
                        <strong>${storeName}</strong>
                        <div class="store-popup-actions">
                            <a href="${directionsUrl}" target="_blank" rel="noopener" title="${window.I18N.directions}">➜</a>
                        </div>
                    </div>
                    <p class="store-popup-address">${address}</p>
                </div>
            `;

                L.marker([lat, lng]).addTo(map)
                    .bindPopup(popupHtml, {
                        closeButton: false,
                        minWidth: 300,
                        maxWidth: 320,
                    })
                    .openPopup();

                setTimeout(function () {
                    map.panBy([0, -50]);
                }, 200);
            }
            if (address) {
                fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(address)}`)
                    .then((res) => res.json())
                    .then((data) => {
                        if (data && data[0]) {
                            const lat = parseFloat(data[0].lat);
                            const lng = parseFloat(data[0].lon);
                            map.setView([lat, lng], 16);
                            addMarker(lat, lng);
                        } else {
                            addMarker(fallbackLat, fallbackLng);
                        }
                    })
                    .catch(() => addMarker(fallbackLat, fallbackLng));
            } else {
                addMarker(fallbackLat, fallbackLng);
            }
        });
    </script>
@endpush