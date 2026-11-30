<footer class="footer" id="about">
    <div class="container-ww">
        <div class="footer-grid">
            <div>
                <img src="{{ asset('assets/images/text-logo-maroon.png') }}" alt="Donat Wawa" class="footer-logo-img" style="margin-bottom:14px;">
                <p class="footer-about">{{ __('Sharing handcrafted happiness one pillowy bite at a time. Local, fresh, and always artisanal.') }}</p>
            </div>
            <div class="footer-col">
                <h4>{{ mb_strtoupper(__('Store')) }}</h4>
                <a href="#">{!! __('Store Hours: :open - :close', ['open' => '<span data-store-hours="open">' . e($storeStatus['hours']['open'] ?? '09.00') . '</span>', 'close' => '<span data-store-hours="close">' . e($storeStatus['hours']['close'] ?? '21.00') . '</span>']) !!}</a>
                <a href="#">Jl. Pahlawan No. 339, Balearjosari, Kec. Blimbing, Kota Malang</a>
            </div>
            <div class="footer-col">
                <h4>{{ mb_strtoupper(__('Contact')) }}</h4>
                <a href="#">Instagram</a>
                <a href="#">WhatsApp</a>
            </div>
            <div class="footer-col">
                <h4>{{ mb_strtoupper(__('Navigation')) }}</h4>
                <a href="{{ url('/') }}">{{ __('Home') }}</a>
                <a href="{{ url('/menu') }}">{{ __('Menu') }}</a>
                <a href="{{ url('/about') }}">{{ __('About') }}</a>
            </div>
        </div>
        <div class="footer-bottom">&copy; {{ date('Y') }} Donat Wawa. {{ __('All rights reserved.') }}</div>
    </div>
</footer>