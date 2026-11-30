@extends('layouts.admin')

@section('title', 'Delivery Fee Management — Donat Wawa')

@push('styles')
    @vite('resources/css/admin/delivery-zone.css')
@endpush

@section('content')

    @php
        $formatRupiah = fn ($amount) => $amount === null ? '—' : 'Rp ' . number_format($amount, 0, ',', '.');
        $formatKm = fn ($km) => $km === null ? '—' : rtrim(rtrim(number_format($km, 1, '.', ''), '0'), '.') . ' km';

        $sortLabels = [
            'area' => 'Area (A-Z)',
            'distance' => 'Distance',
            'latest' => 'Latest',
            'fee_low' => 'Fee: Low to High',
            'fee_high' => 'Fee: High to Low',
        ];

        $oldActive = old('is_active', '1') === '1';

        $guideText = collect($feeGuide)
            ->take(5)
            ->map(fn ($g) => rtrim(rtrim(number_format($g[0], 1, '.', ''), '0'), '.') . '–' . rtrim(rtrim(number_format($g[1], 1, '.', ''), '0'), '.') . ' km: ' . $formatRupiah($g[2]))
            ->implode('  ·  ');
    @endphp

    <div class="admin-page-header">
        <div>
            <h1>{{ __('Delivery Fee Management') }}</h1>
            <p>{{ __('Set one fixed delivery fee for each village (kelurahan/desa) we deliver to. Customers pick their area at checkout and see this fee.') }}</p>
        </div>
        <button type="button" class="admin-btn" onclick="openAreaModal('add')">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"></path>
            </svg>
            {{ __('Add Delivery Area') }}
        </button>
    </div>

    <div class="admin-card">
        <p class="zone-guide">
            <strong>{{ __('Fee guide by distance') }}</strong>
            ({{ __('from :origin', ['origin' => $originLabel]) }}): {{ $guideText }}
        </p>

        <div class="admin-toolbar">
            <div class="admin-filter-pills">
                <a href="{{ route('admin.delivery-area', array_filter(['search' => $search, 'sort' => $sort])) }}"
                    class="admin-filter-pill {{ $status === 'all' ? 'is-active' : '' }}">{{ __('All') }}</a>
                @foreach ($statusLabels as $key => $label)
                    <a href="{{ route('admin.delivery-area', array_filter(['status' => $key, 'search' => $search, 'sort' => $sort])) }}"
                        class="admin-filter-pill {{ $status === $key ? 'is-active' : '' }}">{{ __($label) }}</a>
                @endforeach
            </div>

            <form method="GET" class="admin-sort" id="sortForm">
                <label for="sortTrigger">{{ __('Sort by:') }}</label>
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="sort" id="sortValue" value="{{ $sort }}">

                <div class="admin-select" id="sortSelect">
                    <button type="button" class="admin-select-trigger" id="sortTrigger" aria-haspopup="listbox"
                        aria-expanded="false">
                        <span id="sortTriggerLabel">{{ __($sortLabels[$sort] ?? 'Area (A-Z)') }}</span>
                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none">
                            <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>
                    <ul class="admin-select-menu" id="sortMenu" role="listbox">
                        @foreach ($sortLabels as $key => $label)
                            <li role="option" data-value="{{ $key }}"
                                class="admin-select-option {{ $sort === $key ? 'is-selected' : '' }}">{{ __($label) }}</li>
                        @endforeach
                    </ul>
                </div>
            </form>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table zone-table">
                <thead>
                    <tr>
                        <th>{{ __('No.') }}</th>
                        <th>{{ __('Village') }}</th>
                        <th>{{ __('District') }}</th>
                        <th>{{ __('City') }}</th>
                        <th>{{ __('Distance (KM)') }}</th>
                        <th>{{ __('Delivery Fee') }}</th>
                        <th class="zone-col-status">{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($areas as $area)
                        @php $state = $area->is_available ? 'active' : 'inactive'; @endphp
                        <tr>
                            <td>{{ $areas->firstItem() + $loop->index }}</td>
                            <td class="zone-nowrap"><strong>{{ $area->village }}</strong></td>
                            <td class="zone-nowrap">{{ $area->district }}</td>
                            <td class="zone-nowrap">{{ $area->city }}</td>
                            <td class="zone-nowrap">{{ $formatKm($area->distance_km) }}</td>
                            <td class="zone-nowrap">{{ $formatRupiah($area->fee) }}</td>
                            <td class="zone-col-status">
                                <span class="zone-status-pill zone-status-{{ $state }}">
                                    {{ __($statusLabels[$state]) }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-table-actions">
                                    <button type="button" class="admin-icon-btn"
                                        aria-label="{{ __('Edit area :p1', ['p1' => $area->village]) }}"
                                        onclick="openAreaModal('edit', this)"
                                        data-area-id="{{ $area->id }}"
                                        data-city="{{ $area->city }}"
                                        data-district="{{ $area->district }}"
                                        data-village="{{ $area->village }}"
                                        data-distance="{{ $area->distance_km }}"
                                        data-fee="{{ $area->fee }}"
                                        data-active="{{ $area->is_active ? '1' : '0' }}"
                                        data-update-url="{{ route('admin.delivery-area.update', $area->id) }}">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                        </svg>
                                    </button>
                                    <form action="{{ route('admin.delivery-area.destroy', $area->id) }}" method="POST"
                                        class="admin-delete-form" data-name="{{ $area->village }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="admin-icon-btn admin-icon-btn-danger"
                                            aria-label="{{ __('Delete area :p1', ['p1' => $area->village]) }}"
                                            onclick="openDeleteModal(this.closest('form'))">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M3 6h18"></path>
                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                <path d="M10 11v6M14 11v6"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="8">{{ __('No delivery areas found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-pagination">
            <span class="admin-pagination-info">
                {{ __('Showing :count of :total entries', ['count' => $areas->count(), 'total' => $areas->total()]) }}
            </span>
            {{ $areas->onEachSide(1)->links('admin.partials.pagination') }}
        </div>
    </div>

    {{-- Add / Edit popup --}}
    <div class="admin-modal-overlay admin-modal-overlay-center zone-modal-overlay" id="areaModalOverlay">
        <div class="admin-modal zone-modal" role="dialog" aria-modal="true" aria-labelledby="areaModalTitle">
            <div class="zone-modal-head">
                <h2 id="areaModalTitle">{{ __('Add Delivery Area') }}</h2>
                <button type="button" class="admin-modal-close" onclick="closeAreaModal()" aria-label="{{ __('Close') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round">
                        <path d="M18 6 6 18M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="areaForm" method="POST" action="{{ route('admin.delivery-area.store') }}" novalidate>
                @csrf
                <input type="hidden" name="_method" id="areaMethod" value="POST" disabled>
                <input type="hidden" name="_mode" id="areaMode" value="{{ old('_mode', 'add') }}">
                <input type="hidden" name="_area_id" id="areaId" value="{{ old('_area_id') }}">
                <input type="hidden" name="is_active" id="areaActive" value="{{ $oldActive ? '1' : '0' }}">

                <div class="zone-modal-body">
                    <p class="zone-hint zone-hint-top" id="areaAddNote">{{ __('If this village already exists, its distance and fee will be updated instead of creating a duplicate.') }}</p>

                    <div class="zone-field">
                        <label for="area_city">{{ __('City') }}</label>
                        <div class="zone-input {{ $errors->has('city') ? 'has-error' : '' }}" id="cityBox">
                            <select name="city" id="area_city">
                                @foreach ($cities as $city)
                                    <option value="{{ $city }}" @selected(old('city', $cities[0]) === $city)>{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span class="zone-error" id="cityError">@error('city'){{ $message }}@enderror</span>
                    </div>

                    <div class="zone-field">
                        <label for="area_district">{{ __('District (Kecamatan)') }}</label>
                        <div class="zone-input {{ $errors->has('district') ? 'has-error' : '' }}" id="districtBox">
                            <input type="text" name="district" id="area_district" maxlength="60" list="districtOptions"
                                placeholder="{{ __('Example: Blimbing') }}" value="{{ old('district') }}" autocomplete="off">
                        </div>
                        <datalist id="districtOptions">
                            @foreach ($districts as $district)
                                <option value="{{ $district }}"></option>
                            @endforeach
                        </datalist>
                        <span class="zone-error" id="districtError">@error('district'){{ $message }}@enderror</span>
                    </div>

                    <div class="zone-field">
                        <label for="area_village">{{ __('Village (Kelurahan/Desa)') }}</label>
                        <div class="zone-input {{ $errors->has('village') ? 'has-error' : '' }}" id="villageBox">
                            <input type="text" name="village" id="area_village" maxlength="80"
                                placeholder="{{ __('Example: Balearjosari') }}" value="{{ old('village') }}" autocomplete="off">
                        </div>
                        <span class="zone-error" id="villageError">@error('village'){{ $message }}@enderror</span>
                    </div>

                    <div class="zone-field-row">
                        <div class="zone-field">
                            <label for="area_distance">{{ __('Distance (KM)') }}</label>
                            <div class="zone-input {{ $errors->has('distance_km') ? 'has-error' : '' }}" id="distanceBox">
                                <input type="number" name="distance_km" id="area_distance" min="0" max="99.9" step="0.1"
                                    placeholder="0.0" value="{{ old('distance_km') }}">
                                <span>km</span>
                            </div>
                            <span class="zone-error" id="distanceError">@error('distance_km'){{ $message }}@enderror</span>
                        </div>

                        <div class="zone-field">
                            <label for="area_fee">{{ __('Delivery Fee') }}</label>
                            <div class="zone-input {{ $errors->has('fee') ? 'has-error' : '' }}" id="feeBox">
                                <span>Rp</span>
                                <input type="number" name="fee" id="area_fee" min="0" step="500" placeholder="0"
                                    value="{{ old('fee') }}">
                            </div>
                            <span class="zone-error" id="feeError">@error('fee'){{ $message }}@enderror</span>
                        </div>
                    </div>
                    <p class="zone-hint" id="feeHint"></p>

                    <div class="zone-toggle">
                        <button type="button" class="admin-toggle-switch {{ $oldActive ? 'is-on' : '' }}"
                            id="areaToggle" role="switch" aria-checked="{{ $oldActive ? 'true' : 'false' }}"
                            aria-labelledby="areaToggleLabel"></button>
                        <span id="areaToggleLabel">{{ __('Active') }}</span>
                    </div>
                </div>

                <div class="zone-modal-footer">
                    <button type="button" class="admin-btn admin-btn-ghost" onclick="closeAreaModal()">{{ __('Cancel') }}</button>
                    <button type="submit" class="admin-btn" id="areaSubmit">{{ __('Save') }}</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete confirmation (same pattern as the product page) --}}
    <div class="admin-modal-overlay admin-modal-overlay-center" id="deleteModalOverlay">
        <div class="admin-modal admin-modal-sm">
            <div class="admin-modal-head">
                <div>
                    <h2>{{ __('Delete Area?') }}</h2>
                    <p class="admin-modal-subtitle" id="deleteModalText">{{ __('Are you sure you want to delete this area?') }}</p>
                </div>
                <button type="button" class="admin-modal-close" onclick="closeDeleteModal()" aria-label="{{ __('Close') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round">
                        <path d="M18 6 6 18M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="admin-form-actions">
                <div class="admin-form-actions-right">
                    <button type="button" class="admin-btn admin-btn-outline"
                        onclick="closeDeleteModal()">{{ __('Cancel') }}</button>
                    <button type="button" class="admin-btn admin-btn-danger" id="deleteConfirmBtn">{{ __('Delete Area') }}</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        /* Sort-by dropdown (same behaviour as the other admin index pages) */
        (function () {
            const sortSelect = document.getElementById('sortSelect');
            const sortTrigger = document.getElementById('sortTrigger');
            const sortTriggerLabel = document.getElementById('sortTriggerLabel');
            const sortMenu = document.getElementById('sortMenu');
            const sortValue = document.getElementById('sortValue');
            const sortForm = document.getElementById('sortForm');

            function closeSortMenu() {
                sortSelect.classList.remove('is-open');
                sortTrigger.setAttribute('aria-expanded', 'false');
            }

            sortTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = sortSelect.classList.toggle('is-open');
                sortTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            sortMenu.querySelectorAll('.admin-select-option').forEach(function (opt) {
                opt.addEventListener('click', function () {
                    sortValue.value = opt.dataset.value;
                    sortTriggerLabel.textContent = opt.textContent;
                    sortMenu.querySelectorAll('.admin-select-option').forEach(function (o) { o.classList.remove('is-selected'); });
                    opt.classList.add('is-selected');
                    closeSortMenu();
                    sortForm.submit();
                });
            });

            document.addEventListener('click', function (e) {
                if (!sortSelect.contains(e.target)) closeSortMenu();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeSortMenu();
            });
        })();

        /* Add / Edit area popup */
        (function () {
            const STORE_URL = @json(route('admin.delivery-area.store'));
            const GUIDE = @json($feeGuide);

            const overlay = document.getElementById('areaModalOverlay');
            const form = document.getElementById('areaForm');
            const title = document.getElementById('areaModalTitle');
            const submitBtn = document.getElementById('areaSubmit');
            const methodField = document.getElementById('areaMethod');
            const modeField = document.getElementById('areaMode');
            const idField = document.getElementById('areaId');
            const activeField = document.getElementById('areaActive');
            const toggle = document.getElementById('areaToggle');
            const toggleLabel = document.getElementById('areaToggleLabel');
            const addNote = document.getElementById('areaAddNote');

            const cityInput = document.getElementById('area_city');
            const districtInput = document.getElementById('area_district');
            const villageInput = document.getElementById('area_village');
            const distanceInput = document.getElementById('area_distance');
            const feeInput = document.getElementById('area_fee');
            const feeHint = document.getElementById('feeHint');

            const fields = {
                city: { input: cityInput, box: document.getElementById('cityBox'), error: document.getElementById('cityError') },
                district: { input: districtInput, box: document.getElementById('districtBox'), error: document.getElementById('districtError') },
                village: { input: villageInput, box: document.getElementById('villageBox'), error: document.getElementById('villageError') },
                distance: { input: distanceInput, box: document.getElementById('distanceBox'), error: document.getElementById('distanceError') },
                fee: { input: feeInput, box: document.getElementById('feeBox'), error: document.getElementById('feeError') },
            };

            let feeTouched = false;

            function formatRupiah(n) {
                return 'Rp ' + Number(n).toLocaleString('id-ID');
            }

            function guideFee(km) {
                for (const g of GUIDE) {
                    if (km >= g[0] && km < g[1]) return g[2];
                }
                return null;
            }

            /* Suggest the fee from the distance guide; never overwrite a fee the admin typed. */
            function refreshHint() {
                const raw = distanceInput.value.trim();
                feeHint.textContent = '';

                if (raw === '' || isNaN(Number(raw))) return;

                const suggested = guideFee(Number(raw));
                if (suggested === null) return;

                feeHint.textContent = @json(__('Guide for this distance:')) + ' ' + formatRupiah(suggested);

                if (!feeTouched) feeInput.value = suggested;
            }

            function setActive(isActive) {
                activeField.value = isActive ? '1' : '0';
                toggle.classList.toggle('is-on', isActive);
                toggle.setAttribute('aria-checked', isActive ? 'true' : 'false');
                toggleLabel.textContent = isActive ? @json(__('Active')) : @json(__('Inactive'));
            }

            function clearErrors() {
                Object.values(fields).forEach(function (f) {
                    f.error.textContent = '';
                    f.box.classList.remove('has-error');
                });
            }

            function fail(name, message) {
                fields[name].error.textContent = message;
                fields[name].box.classList.add('has-error');
            }

            function show() {
                overlay.classList.add('open');
                document.body.style.overflow = 'hidden';
                villageInput.focus();
            }

            function configure(mode, btn, keepValues) {
                modeField.value = mode;
                addNote.hidden = mode === 'edit';

                if (mode === 'edit') {
                    form.action = btn.dataset.updateUrl;
                    methodField.value = 'PUT';
                    methodField.disabled = false;
                    idField.value = btn.dataset.areaId;
                    title.textContent = @json(__('Edit Delivery Area'));
                    submitBtn.textContent = @json(__('Update'));

                    if (!keepValues) {
                        cityInput.value = btn.dataset.city;
                        districtInput.value = btn.dataset.district;
                        villageInput.value = btn.dataset.village;
                        distanceInput.value = btn.dataset.distance;
                        feeInput.value = btn.dataset.fee;
                        feeTouched = true; /* keep the saved fee; the guide is only a hint while editing */
                        setActive(btn.dataset.active === '1');
                    }
                } else {
                    form.action = STORE_URL;
                    methodField.disabled = true;
                    idField.value = '';
                    title.textContent = @json(__('Add Delivery Area'));
                    submitBtn.textContent = @json(__('Save'));

                    if (!keepValues) {
                        cityInput.selectedIndex = 0;
                        districtInput.value = '';
                        villageInput.value = '';
                        distanceInput.value = '';
                        feeInput.value = '';
                        feeTouched = false;
                        setActive(true);
                    }
                }

                refreshHint();
            }

            window.openAreaModal = function (mode, btn) {
                clearErrors();
                configure(mode, btn, false);
                show();
            };

            window.closeAreaModal = function () {
                overlay.classList.remove('open');
                document.body.style.overflow = '';
            };

            toggle.addEventListener('click', function () {
                setActive(activeField.value !== '1');
            });

            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) closeAreaModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && overlay.classList.contains('open')) closeAreaModal();
            });

            Object.entries(fields).forEach(function ([name, f]) {
                f.input.addEventListener('input', function () {
                    f.error.textContent = '';
                    f.box.classList.remove('has-error');
                });
            });

            distanceInput.addEventListener('input', refreshHint);
            feeInput.addEventListener('input', function () { feeTouched = feeInput.value !== ''; });

            /* The server validates the same rules; this only saves a round trip */
            form.addEventListener('submit', function (e) {
                clearErrors();
                let valid = true;

                if (districtInput.value.trim() === '') {
                    fail('district', @json(__('Please enter the district (kecamatan).')));
                    valid = false;
                }

                if (villageInput.value.trim() === '') {
                    fail('village', @json(__('Please enter the village (kelurahan/desa).')));
                    valid = false;
                }

                if (distanceInput.value !== '' && Number(distanceInput.value) < 0) {
                    fail('distance', @json(__('The distance cannot be negative.')));
                    valid = false;
                }

                if (activeField.value === '1' && (feeInput.value === '' || Number(feeInput.value) < 0)) {
                    fail('fee', @json(__('Please enter the delivery fee.')));
                    valid = false;
                }

                if (!valid) e.preventDefault();
            });

            /* Re-open the popup after a server-side validation error */
            @if ($errors->any() && $retryMode)
                (function () {
                    @if ($retryMode === 'edit' && $retryId)
                        const btn = document.querySelector('[data-area-id="{{ $retryId }}"]');
                        if (btn) { configure('edit', btn, true); setActive(activeField.value === '1'); show(); }
                    @else
                        configure('add', null, true);
                        setActive(activeField.value === '1');
                        show();
                    @endif
                })();
            @endif
        })();

        /* Delete confirmation */
        (function () {
            const overlay = document.getElementById('deleteModalOverlay');
            const text = document.getElementById('deleteModalText');
            const confirmBtn = document.getElementById('deleteConfirmBtn');
            let activeForm = null;

            window.openDeleteModal = function (form) {
                activeForm = form;
                text.textContent = @json(__('Are you sure you want to delete :name? This action cannot be undone.')).replace(':name', form.dataset.name);
                overlay.classList.add('open');
                document.body.style.overflow = 'hidden';
            };

            window.closeDeleteModal = function () {
                overlay.classList.remove('open');
                document.body.style.overflow = '';
                activeForm = null;
            };

            confirmBtn.addEventListener('click', function () {
                if (activeForm) activeForm.submit();
            });

            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) closeDeleteModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && overlay.classList.contains('open')) closeDeleteModal();
            });
        })();
    </script>
@endpush
