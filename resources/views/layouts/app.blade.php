<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('messages.brand_full') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-bio-ice text-bio-navy">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-bio-white border-b border-bio-blue/10">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="bg-bio-darkest text-bio-ice">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid gap-8 md:grid-cols-3">
                    <div>
                        <img src="{{ asset('images/logo.svg') }}" alt="{{ __('messages.brand') }}" class="h-12 w-auto">
                        <p class="mt-4 text-sm leading-7 text-bio-ice/80">{{ __('messages.footer_about') }}</p>
                    </div>
                    <div>
                        <h2 class="font-bold text-bio-white">{{ __('messages.links') }}</h2>
                        <ul class="mt-4 space-y-2 text-sm">
                            <li><a href="{{ route('home') }}" class="hover:text-bio-cyan">{{ __('messages.home') }}</a></li>
                            <li><a href="{{ route('products.index') }}" class="hover:text-bio-cyan">{{ __('messages.products') }}</a></li>
                            <li><a href="{{ route('contact.index') }}" class="hover:text-bio-cyan">{{ __('messages.contact') }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="font-bold text-bio-white">{{ __('messages.footer_contact') }}</h2>
                        <p class="mt-4 text-sm">{{ __('messages.syria_aleppo') }}</p>
                        <a href="mailto:contact@bioexon.org" class="mt-2 inline-block text-sm text-bio-cyan hover:text-bio-white">contact@bioexon.org</a>
                    </div>
                </div>
                <div class="border-t border-white/10 py-4 text-center text-xs text-bio-ice/60">
                    {{ __('messages.copyright', ['year' => date('Y')]) }}
                </div>
            </footer>
        </div>
    </body>
</html>
