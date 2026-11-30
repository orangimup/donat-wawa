@extends('layouts.app')

@section('title', 'Checkout — Donat Wawa')

@section('body-class', 'page-checkout')

@section('hide-footer')
@endsection

@push('styles')
    @vite(['resources/css/product.css', 'resources/css/checkout.css'])
@endpush

@section('content')

    <div class="container-ww checkout-page">
        <div class="checkout-header">
            <h1>{{ __('Checkout') }}</h1>
        </div>

        @include('partials.store-notice')

        <div id="checkoutEmpty" class="checkout-empty" hidden>
            <p>{{ __('Your basket is empty.') }}</p>
            <a href="{{ url('/menu') }}" class="btn btn-primary">{{ __('View Menu') }}</a>
        </div>

        <div id="checkoutContent" class="checkout-layout" hidden>
            <div class="checkout-card">
                <h2>{{ __('Order Summary') }}</h2>

                <div class="checkout-items" id="checkoutItems"></div>

                <div class="checkout-totals">
                    <div class="checkout-totals-row">
                        <span>{{ __('Subtotal') }}</span>
                        <span id="checkoutSubtotal">Rp0</span>
                    </div>
                    <div class="checkout-totals-row">
                        <span>{{ __('Shipping Fee') }}</span>
                        <span id="checkoutShippingFee">Rp0</span>
                    </div>
                    <div class="checkout-totals-row checkout-totals-final">
                        <span>{{ __('Total') }}</span>
                        <span id="checkoutTotal">Rp0</span>
                    </div>
                </div>
            </div>

            <div class="checkout-card">
                <h2>{{ __('Customer & Delivery Details') }}</h2>

                <form class="checkout-form" id="checkoutForm" onsubmit="return false;">
                    <label class="checkout-field">
                        <span class="checkout-field-label">{{ __('Full Name') }}<span class="required-mark">*</span></span>
                        <input type="text" name="name" placeholder="{{ __('Enter your full name') }}"
                            value="{{ auth()->user()->name ?? '' }}" required>
                    </label>

                    <label class="checkout-field">
                        <span class="checkout-field-label">{{ __('Email') }}</span>
                        <div class="checkout-field-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="10" width="16" height="10" rx="2"></rect>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            </svg>
                            <input type="email" name="email" placeholder="customer@donatwawa.com"
                                value="{{ auth()->user()->email ?? '' }}" readonly>
                        </div>
                    </label>

                    <label class="checkout-field">
                        <span class="checkout-field-label">{{ __('Phone Number') }}<span
                                class="required-mark">*</span></span>
                        <div class="checkout-field-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z">
                                </path>
                            </svg>
                            <input type="tel" name="phone" placeholder="08xx xxxx xxxx"
                                value="{{ auth()->user()->phone ?? '' }}" pattern="[0-9+\s-]{8,15}" required>
                        </div>
                    </label>

                    <div class="checkout-field-group">
                        <span class="checkout-field-label">{{ __('Delivery Area') }}<span
                                class="required-mark">*</span></span>

                        <div class="checkout-field checkout-field-select">
                            <span class="checkout-sublabel">{{ __('City / Regency') }}</span>
                            <div class="area-select" id="areaCity" data-empty="{{ __('Loading...') }}">
                                <button type="button" class="area-select-trigger is-placeholder" aria-haspopup="listbox"
                                    aria-expanded="false">
                                    <span class="area-select-label">{{ __('Select city / regency') }}</span>
                                    <svg width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true">
                                        <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <ul class="area-select-menu" role="listbox"></ul>
                            </div>
                        </div>

                        <div class="checkout-field checkout-field-select">
                            <span class="checkout-sublabel">{{ __('District (Kecamatan)') }}</span>
                            <div class="area-select" id="areaDistrict" data-empty="{{ __('Select a city first') }}">
                                <button type="button" class="area-select-trigger is-placeholder" aria-haspopup="listbox"
                                    aria-expanded="false">
                                    <span class="area-select-label">{{ __('Select district') }}</span>
                                    <svg width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true">
                                        <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <ul class="area-select-menu" role="listbox"></ul>
                            </div>
                        </div>

                        <div class="checkout-field checkout-field-select">
                            <span class="checkout-sublabel">{{ __('Village (Kelurahan/Desa)') }}</span>
                            <div class="area-select" id="areaVillage" data-empty="{{ __('Select a district first') }}">
                                <button type="button" class="area-select-trigger is-placeholder" aria-haspopup="listbox"
                                    aria-expanded="false">
                                    <span class="area-select-label">{{ __('Select village') }}</span>
                                    <svg width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true">
                                        <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <ul class="area-select-menu" role="listbox"></ul>
                            </div>
                        </div>

                        <input type="hidden" id="deliveryAreaId" name="delivery_area_id">
                        <p class="checkout-area-note" id="areaNote" data-state="">{{ __('Choose your area to see the shipping fee.') }}</p>
                    </div>

                    <label class="checkout-field">
                        <span class="checkout-field-label">{{ __('Street & House Details') }}<span
                                class="required-mark">*</span></span>
                        <input type="text" id="addressDetail" name="address_detail" maxlength="200" required
                            placeholder="{{ __('Street name, house number, RT/RW, landmark (e.g. green gate next to the mosque)') }}">
                    </label>
                </form>
            </div>
        </div>
    </div>

    <div class="checkout-payment-bar" id="checkoutPaymentBar" hidden>
        <div class="checkout-payment-inner">
            <div>
                <span class="checkout-payment-label">{{ __('Total Payment') }}</span>
                <strong id="checkoutPaymentTotal">IDR 0</strong>
            </div>
            <button type="button" class="btn btn-primary checkout-pay-btn @if (! ($storeStatus['open'] ?? true)) is-closed @endif"
                id="checkoutPayBtn" @disabled(! ($storeStatus['open'] ?? true))>
                {{ ($storeStatus['open'] ?? true) ? __('Proceed to Payment') : __('Ordering closed') }}
            </button>
        </div>
    </div>

@endsection

@push('scripts')
    @vite('resources/js/basket.js')
    @php
        $checkoutText = [
            'chooseArea' => __('Choose your area to see the shipping fee.'),
            'selectCity' => __('Select city / regency'),
            'selectDistrict' => __('Select district'),
            'selectVillage' => __('Select village'),
            'feeFor' => __('Shipping fee to :village', ['village' => ':village']),
            'noAreas' => __('Delivery areas are not available right now. Please try again later.'),
            'pickArea' => __('Please choose your city, district and village.'),
            'calculating' => __('Calculating shipping fee...'),
            'loading' => __('Loading...'),
            'pickCityFirst' => __('Select a city first'),
            'pickDistrictFirst' => __('Select a district first'),
            'loadFailed' => __('Could not load the list. Please reload the page.'),
        ];
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const T = @json($checkoutText);
            let pendingPayment = null;
            let shippingQuote = null;
            const REGIONS_URL = '{{ route('checkout.regions') }}';
            const QUOTE_URL = '{{ route('checkout.quote') }}';

            function adjustBottomPadding() {
                const bar = document.getElementById('checkoutPaymentBar');
                const page = document.querySelector('.checkout-page');
                if (bar && !bar.hidden) {
                    page.style.paddingBottom = (bar.offsetHeight + 40) + 'px';
                } else {
                    page.style.paddingBottom = '56px';
                }
            }

            function render() {
                const items = DonatBasket.getItems();
                const empty = document.getElementById('checkoutEmpty');
                const content = document.getElementById('checkoutContent');
                const paymentBar = document.getElementById('checkoutPaymentBar');

                if (items.length === 0) {
                    empty.hidden = false;
                    content.hidden = true;
                    paymentBar.hidden = true;
                    adjustBottomPadding();
                    return;
                }

                empty.hidden = true;
                content.hidden = false;
                paymentBar.hidden = false;

                const list = document.getElementById('checkoutItems');
                list.innerHTML = items.map(function (item) {
                    return `
                                    <div class="checkout-item" data-slug="${item.slug}">
                                        <img src="${item.image}" alt="${item.name}">
                                        <div class="checkout-item-info">
                                            <strong>${item.name}</strong>
                                            <span>${DonatBasket.format(item.price)}</span>
                                            <div class="qty-stepper">
                                                <button type="button" class="qty-btn" data-action="dec">−</button>
                                                <span class="checkout-item-qty">${item.qty}</span>
                                                <button type="button" class="qty-btn" data-action="inc">+</button>
                                            </div>
                                        </div>
                                        <div class="checkout-item-side">
                                            <button type="button" class="checkout-item-remove" aria-label="${window.I18N.remove}">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"></path></svg>
                                            </button>
                                            <strong class="checkout-item-total">${DonatBasket.format(item.price * item.qty)}</strong>
                                        </div>
                                    </div>
                                `;
                }).join('');

                const subtotal = DonatBasket.getTotalPrice();
                const shipping = shippingQuote ? shippingQuote.fee : 0;
                const total = subtotal + shipping;

                document.getElementById('checkoutSubtotal').textContent = DonatBasket.format(subtotal);
                document.getElementById('checkoutShippingFee').textContent = shippingQuote ? DonatBasket.format(shipping) : '-';
                document.getElementById('checkoutTotal').textContent = DonatBasket.format(total);
                document.getElementById('checkoutPaymentTotal').textContent = 'IDR ' + total.toLocaleString('id-ID');

                adjustBottomPadding();
            }

            document.getElementById('checkoutItems').addEventListener('click', function (e) {
                const row = e.target.closest('.checkout-item');
                if (!row) return;
                const slug = row.dataset.slug;
                const item = DonatBasket.getItems().find(function (i) { return i.slug === slug; });
                if (!item) return;

                if (e.target.closest('[data-action="inc"]')) {
                    DonatBasket.setQty(slug, item.qty + 1);
                } else if (e.target.closest('[data-action="dec"]')) {
                    DonatBasket.setQty(slug, item.qty - 1);
                } else if (e.target.closest('.checkout-item-remove')) {
                    DonatBasket.removeItem(slug);
                }
            });

            /* ---------- Delivery area (kota -> kecamatan -> kelurahan) & ongkir ---------- */
            const areaNote = document.getElementById('areaNote');
            const addressDetail = document.getElementById('addressDetail');

            function setNote(text, state) {
                areaNote.textContent = text;
                areaNote.dataset.state = state || '';
            }

            function createDropdown(root) {
                const trigger = root.querySelector('.area-select-trigger');
                const label = root.querySelector('.area-select-label');
                const menu = root.querySelector('.area-select-menu');
                const listeners = [];
                const state = { value: '', text: '', placeholder: label.textContent, empty: root.dataset.empty };

                function placeMenu() {
                    const rect = trigger.getBoundingClientRect();
                    const bar = document.getElementById('checkoutPaymentBar');
                    const barHeight = bar ? bar.offsetHeight : 0;
                    const below = window.innerHeight - rect.bottom - barHeight - 16;
                    const above = rect.top - 90;
                    const up = below < 200 && above > below;
                    const room = up ? above : below;

                    root.classList.toggle('is-up', up);
                    menu.style.maxHeight = Math.max(140, Math.min(260, room)) + 'px';
                }

                function setOpen(open) {
                    if (open) { placeMenu(); }
                    root.classList.toggle('is-open', open);
                    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                }

                function showMessage(text) {
                    menu.innerHTML = '';
                    const li = document.createElement('li');
                    li.className = 'area-select-empty';
                    li.textContent = text;
                    menu.appendChild(li);
                }

                function choose(value, text) {
                    state.value = value;
                    state.text = text;
                    label.textContent = text || state.placeholder;
                    trigger.classList.toggle('is-placeholder', !value);
                    trigger.classList.remove('is-invalid');
                    Array.prototype.forEach.call(menu.querySelectorAll('.area-select-option'), function (li) {
                        li.classList.toggle('is-selected', value !== '' && li.dataset.value === value);
                    });
                }

                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const willOpen = !root.classList.contains('is-open');
                    if (willOpen) {
                        document.dispatchEvent(new CustomEvent('area-select:open', { detail: root }));
                    }
                    setOpen(willOpen);
                });

                document.addEventListener('area-select:open', function (e) {
                    if (e.detail !== root) { setOpen(false); }
                });

                menu.addEventListener('click', function (e) {
                    const li = e.target.closest('.area-select-option');
                    if (!li) { return; }
                    choose(li.dataset.value, li.textContent);
                    setOpen(false);
                    listeners.forEach(function (cb) { cb(); });
                });

                document.addEventListener('click', function (e) {
                    if (!root.contains(e.target)) { setOpen(false); }
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') { setOpen(false); }
                });

                showMessage(state.empty);

                return {
                    get value() { return state.value; },
                    get text() { return state.text; },
                    fill: function (placeholder, options, emptyText) {
                        state.placeholder = placeholder;
                        menu.innerHTML = '';
                        if (options.length === 0) {
                            showMessage(emptyText || state.empty);
                        }
                        options.forEach(function (opt) {
                            const li = document.createElement('li');
                            li.setAttribute('role', 'option');
                            li.className = 'area-select-option';
                            li.dataset.value = String(opt.value);
                            li.textContent = opt.label;
                            menu.appendChild(li);
                        });
                        choose('', '');
                    },
                    loading: function (placeholder) {
                        state.placeholder = placeholder;
                        showMessage(T.loading);
                        choose('', '');
                    },
                    markInvalid: function () { trigger.classList.add('is-invalid'); },
                    onChange: function (cb) { listeners.push(cb); },
                };
            }

            const citySelect = createDropdown(document.getElementById('areaCity'));
            const districtSelect = createDropdown(document.getElementById('areaDistrict'));
            const villageSelect = createDropdown(document.getElementById('areaVillage'));

            const areaIdInput = document.getElementById('deliveryAreaId');
            let quoteToken = 0;

            function loadRegions(level, parent) {
                const query = new URLSearchParams({ level: level });
                if (parent) { query.set('parent', parent); }

                return fetch(REGIONS_URL + '?' + query.toString(), { headers: { 'Accept': 'application/json' } })
                    .then(function (res) { return res.ok ? res.json() : { data: [] }; })
                    .then(function (body) {
                        return body.data.map(function (row) { return { label: row.name, value: row.id }; });
                    })
                    .catch(function () { return []; });
            }

            function resetQuote() {
                quoteToken++;
                shippingQuote = null;
                pendingPayment = null;
                areaIdInput.value = '';
                setNote(T.chooseArea, '');
                render();
            }

            function updateQuote() {
                resetQuote();

                if (!villageSelect.value) {
                    return;
                }

                const token = quoteToken;
                setNote(T.calculating, '');

                postJson(QUOTE_URL, {
                    regency_id: citySelect.value,
                    district_id: districtSelect.value,
                    village_id: villageSelect.value,
                }).then(function (quote) {
                    if (token !== quoteToken) { return; }
                    areaIdInput.value = quote.delivery_area_id;
                    shippingQuote = { fee: quote.fee, village: quote.village };
                    setNote('', 'ok');
                    render();
                }).catch(function (error) {
                    if (token !== quoteToken) { return; }
                    setNote(error.message, 'error');
                });
            }

            function onCityChange() {
                districtSelect.fill(T.selectDistrict, [], T.pickCityFirst);
                villageSelect.fill(T.selectVillage, [], T.pickDistrictFirst);
                resetQuote();

                if (!citySelect.value) { return; }

                districtSelect.loading(T.selectDistrict);

                loadRegions('districts', citySelect.value).then(function (options) {
                    districtSelect.fill(T.selectDistrict, options, T.loadFailed);
                    if (options.length === 0) { setNote(T.loadFailed, 'error'); }
                });
            }

            function onDistrictChange() {
                villageSelect.fill(T.selectVillage, [], T.pickDistrictFirst);
                resetQuote();

                if (!districtSelect.value) { return; }

                villageSelect.loading(T.selectVillage);

                loadRegions('villages', districtSelect.value).then(function (options) {
                    villageSelect.fill(T.selectVillage, options, T.loadFailed);
                    if (options.length === 0) { setNote(T.loadFailed, 'error'); }
                });
            }

            citySelect.loading(T.selectCity);

            loadRegions('regencies').then(function (options) {
                citySelect.fill(T.selectCity, options, T.noAreas);
                if (options.length === 0) { setNote(T.noAreas, 'error'); }
            });

            citySelect.onChange(onCityChange);
            districtSelect.onChange(onDistrictChange);
            villageSelect.onChange(updateQuote);

            function fullAddress() {
                const village = villageSelect.text;
                const detail = addressDetail.value.trim();
                const area = village ? village + ', Kec. ' + districtSelect.text + ', ' + citySelect.text : '';
                return detail ? detail + ', ' + area : area;
            }

            function postJson(url, payload) {
                return fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(payload),
                }).then(function (res) {
                    return res.json().catch(function () { return {}; }).then(function (body) {
                        if (!res.ok) {
                            const first = body.errors ? Object.values(body.errors)[0] : null;
                            const error = new Error((first && first[0]) || body.message || window.I18N.somethingWrong);
                            error.status = res.status;
                            throw error;
                        }
                        return body;
                    });
                });
            }

            function createPayment(form, formData, items) {
                const payload = {
                    name: formData.get('name'),
                    phone: formData.get('phone'),
                    delivery_area_id: areaIdInput.value,
                    address_detail: formData.get('address_detail'),
                    items: items.map(function (item) { return { slug: item.slug, qty: item.qty }; }),
                };

                return postJson('{{ route('checkout.store') }}', payload).then(function (order) {
                    return postJson('{{ route('checkout.snap-token') }}', { order_code: order.order_code })
                        .then(function (data) {
                            return { order: order, snapToken: data.snap_token };
                        });
                });
            }

            document.getElementById('checkoutForm').addEventListener('input', function () {
                pendingPayment = null;
            });
            window.addEventListener('basket:updated', function () {
                pendingPayment = null;
            });

            document.getElementById('checkoutPayBtn').addEventListener('click', function () {
                if (window.orderingOpen === false) {
                    return;
                }

                const form = document.getElementById('checkoutForm');

                if (!shippingQuote) {
                    const missing = [citySelect, districtSelect, villageSelect].filter(function (d) { return !d.value; });
                    if (missing.length) {
                        missing[0].markInvalid();
                        setNote(T.pickArea, 'error');
                    }
                    areaNote.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                if (!form.reportValidity()) {
                    return;
                }

                const items = DonatBasket.getItems();
                const formData = new FormData(form);

                const payBtn = document.getElementById('checkoutPayBtn');
                payBtn.disabled = true;
                payBtn.dataset.busy = '1';
                payBtn.textContent = window.I18N.processing;

                function resetButton() {
                    delete payBtn.dataset.busy;
                    // Toko bisa saja tutup selagi pembeli membayar: ikuti status terbaru.
                    const open = window.orderingOpen !== false;
                    payBtn.disabled = !open;
                    payBtn.classList.toggle('is-closed', !open);
                    payBtn.textContent = open ? window.I18N.proceed : window.I18N.orderingClosed;
                }

                const ready = pendingPayment
                    ? Promise.resolve(pendingPayment)
                    : createPayment(form, formData, items);

                ready
                    .then(function (payment) {
                        pendingPayment = payment;

                        const now = new Date();
                        const orderPayload = {
                            code: payment.order.order_code,
                            placedAtLabel: now.toLocaleDateString(window.I18N.locale, {
                                day: 'numeric', month: 'long', year: 'numeric',
                            }) + ', ' + now.toLocaleTimeString(window.I18N.locale, {
                                hour: '2-digit', minute: '2-digit',
                            }) + ' WIB',
                            items: items,
                            subtotal: payment.order.subtotal,
                            shippingFee: payment.order.shipping_fee,
                            total: payment.order.total,
                            name: formData.get('name'),
                            email: formData.get('email'),
                            phone: formData.get('phone'),
                            address: fullAddress(formData),
                        };

                        function wait(ms) {
                            return new Promise(function (resolve) { setTimeout(resolve, ms); });
                        }

                        function verifyPaid(claimedSuccess, attempt) {
                            return postJson('{{ url('/checkout/orders') }}/' + encodeURIComponent(orderPayload.code) + '/sync', {})
                                .then(function (state) {
                                    if (state.paid || !claimedSuccess || attempt >= 2) { return state; }
                                    return wait(2000).then(function () { return verifyPaid(claimedSuccess, attempt + 1); });
                                });
                        }

                        function finish(status, result) {
                            verifyPaid(status === 'success', 0)
                                .then(function (state) {
                                    if (!state.paid) {
                                        alert(window.I18N.paymentNotReceived);
                                        resetButton();
                                        return;
                                    }

                                    orderPayload.status = 'success';
                                    orderPayload.paymentResult = result;
                                    sessionStorage.setItem('donat_last_order', JSON.stringify(orderPayload));
                                    window.location.href = '{{ route('checkout.success') }}';
                                })
                                .catch(function () {
                                    alert(window.I18N.paymentNotReceived);
                                    resetButton();
                                });
                        }

                        window.snap.pay(payment.snapToken, {
                            onSuccess: function (result) { finish('success', result); },
                            onPending: function (result) { finish('pending', result); },
                            onError: function () {
                                alert(window.I18N.paymentFailed);
                                resetButton();
                            },
                            onClose: function () {
                                resetButton();
                            },
                        });
                    })
                    .catch(function (err) {
                        pendingPayment = null;
                        alert(err.message || window.I18N.somethingWrong);
                        resetButton();
                    });
            });

            function syncBasketWithDatabase() {
                const items = DonatBasket.getItems();
                if (items.length === 0) {
                    render();
                    return;
                }

                const slugs = items.map(function (item) { return item.slug; });
                const query = slugs.map(function (s) { return 'slugs[]=' + encodeURIComponent(s); }).join('&');

                fetch('{{ route('checkout.sync-basket') }}?' + query)
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        const fresh = data.items || {};

                        const synced = items
                            .filter(function (item) { return fresh[item.slug] && fresh[item.slug].available; })
                            .map(function (item) {
                                const dbItem = fresh[item.slug];
                                return {
                                    slug: item.slug,
                                    name: dbItem.name,
                                    price: Number(dbItem.price),
                                    image: dbItem.image,
                                    qty: item.qty,
                                };
                            });

                        DonatBasket.replaceAll(synced);
                    })
                    .catch(function () { })
                    .finally(render);
            }

            window.addEventListener('basket:updated', render);
            syncBasketWithDatabase();
        });
    </script>
@endpush