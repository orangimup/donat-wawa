/**
 * Status pemesanan toko, diperbarui lewat AJAX.
 *
 * Browser menanyakan /store-status secara berkala (dan tepat saat jam buka/tutup tiba),
 * lalu memperbarui halaman tanpa reload:
 *   - html[data-ordering]        -> menampilkan/menyembunyikan elemen [data-when="open|closed"]
 *   - [data-store-banner]        -> banner status (judul, keterangan, hitung mundur)
 *   - [data-store-hours="open|close"] -> jam buka/tutup di footer, About, Home
 *   - #checkoutPayBtn            -> tombol bayar di halaman checkout
 *   - window.orderingOpen        -> dibaca basket.js dan skrip halaman
 *   - event "store:status"       -> untuk skrip lain yang perlu bereaksi
 */
(function () {
    const POLL_MS = 30000;
    const REQUEST_TIMEOUT_MS = 8000;
    const MAX_TIMEOUT_MS = 2147483647;

    let status = window.storeStatus || null;
    let clockOffset = 0; // selisih jam server terhadap jam perangkat (ms)
    let pollTimer = null;
    let edgeTimer = null;
    let tickTimer = null;
    let inFlight = false;

    const t = (key, fallback) => (window.I18N && window.I18N[key]) || fallback;

    function serverNow() {
        return Date.now() + clockOffset;
    }

    function syncClock(s) {
        const server = s && Date.parse(s.server_time);
        if (!Number.isNaN(server) && server) {
            clockOffset = server - Date.now();
        }
    }

    /* ---------- hitung mundur ---------- */

    function formatDuration(ms) {
        const minutes = Math.ceil(ms / 60000);
        if (minutes < 1) return t('lessThanMin', '< 1 min');

        const h = Math.floor(minutes / 60);
        const m = minutes % 60;
        const hPart = t('unitHour', ':count h').replace(':count', h);
        const mPart = t('unitMin', ':count min').replace(':count', m);

        if (h === 0) return mPart;
        return m === 0 ? hPart : hPart + ' ' + mPart;
    }

    function chipText(s) {
        if (!s) return null;

        if (s.state === 'closing_soon' && s.closes_at) {
            const left = Date.parse(s.closes_at) - serverNow();
            return t('closesIn', 'Closes in :time').replace(':time', formatDuration(Math.max(left, 0)));
        }

        if (s.state === 'closed_hours' && s.opens_at) {
            const left = Date.parse(s.opens_at) - serverNow();
            return t('opensIn', 'Opens in :time').replace(':time', formatDuration(Math.max(left, 0)));
        }

        return null;
    }

    function tick() {
        const text = chipText(status);

        document.querySelectorAll('[data-store-banner] [data-sb="chip"]').forEach(function (chip) {
            chip.hidden = !text;
            if (chip.textContent !== (text || '')) chip.textContent = text || '';
        });

        // Batas waktu terlewati: jangan menunggu polling berikutnya.
        if (status && status.next_change_at && serverNow() >= Date.parse(status.next_change_at)) {
            refresh();
        }
    }

    function startTicking() {
        stopTicking();
        tick();
        if (chipText(status)) {
            tickTimer = setInterval(tick, 1000);
        }
    }

    function stopTicking() {
        if (tickTimer) clearInterval(tickTimer);
        tickTimer = null;
    }

    /* ---------- memperbarui tampilan ---------- */

    function renderBanners(s) {
        document.querySelectorAll('[data-store-banner]').forEach(function (banner) {
            const title = banner.querySelector('[data-sb="title"]');
            const detail = banner.querySelector('[data-sb="detail"]');
            const wasHidden = banner.hidden;

            if (!s.title) {
                banner.hidden = true;
                return;
            }

            if (title) title.textContent = s.title;
            if (detail) detail.textContent = s.detail || '';
            banner.dataset.tone = s.tone || '';
            banner.hidden = false;

            // Ulangi animasi masuk hanya saat banner baru muncul.
            if (wasHidden) {
                banner.style.animation = 'none';
                void banner.offsetWidth;
                banner.style.animation = '';
            }
        });
    }

    function renderHours(s) {
        document.querySelectorAll('[data-store-hours]').forEach(function (el) {
            const value = s.hours && s.hours[el.dataset.storeHours];
            if (value && el.textContent !== value) el.textContent = value;
        });
    }

    function renderPayButton(open) {
        const btn = document.getElementById('checkoutPayBtn');
        if (!btn || btn.dataset.busy === '1') return;

        btn.disabled = !open;
        btn.classList.toggle('is-closed', !open);
        btn.textContent = open ? t('proceed', 'Proceed to Payment') : t('orderingClosed', 'Ordering closed');
    }

    function apply(next) {
        const previous = status;
        const changed = !previous || previous.version !== next.version;

        status = next;
        window.storeStatus = next;
        window.orderingOpen = !!next.open;
        syncClock(next);

        if (changed) {
            document.documentElement.dataset.ordering = next.open ? 'open' : 'closed';
            renderBanners(next);
            renderHours(next);
            renderPayButton(next.open);

            window.dispatchEvent(new CustomEvent('store:status', {
                detail: { status: next, previous: previous },
            }));
        }

        startTicking();
        scheduleEdge();
    }

    /* ---------- AJAX ---------- */

    function refresh() {
        if (inFlight || !window.storeStatusUrl) return Promise.resolve();
        inFlight = true;

        const controller = 'AbortController' in window ? new AbortController() : null;
        const timeout = controller ? setTimeout(function () { controller.abort(); }, REQUEST_TIMEOUT_MS) : null;

        return fetch(window.storeStatusUrl, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            cache: 'no-store',
            signal: controller ? controller.signal : undefined,
        })
            .then(function (res) {
                if (!res.ok) throw new Error('status ' + res.status);
                return res.json();
            })
            .then(apply)
            .catch(function () {
                // Gagal sementara (offline, server sibuk): tampilan terakhir dipertahankan, coba lagi nanti.
            })
            .finally(function () {
                inFlight = false;
                if (timeout) clearTimeout(timeout);
            });
    }

    function schedulePoll() {
        clearTimeout(pollTimer);
        pollTimer = setTimeout(function () {
            if (!document.hidden) refresh();
            schedulePoll();
        }, POLL_MS);
    }

    // Cek ulang tepat saat status berubah dengan sendirinya (jam buka, 30 menit sebelum tutup, jam tutup).
    function scheduleEdge() {
        clearTimeout(edgeTimer);
        if (!status || !status.next_change_at) return;

        const wait = Date.parse(status.next_change_at) - serverNow() + 400;
        if (wait <= 0) return;

        edgeTimer = setTimeout(refresh, Math.min(wait, MAX_TIMEOUT_MS));
    }

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            refresh();
            startTicking();
        } else {
            stopTicking();
        }
    });
    window.addEventListener('online', refresh);
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) refresh(); // kembali lewat tombol back (bfcache)
    });

    window.StoreStatus = { refresh: refresh, get: function () { return status; } };

    function init() {
        if (status) {
            syncClock(status);
            startTicking();
            scheduleEdge();
        }
        schedulePoll();
        refresh();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
