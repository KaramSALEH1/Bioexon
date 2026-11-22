<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('messages.admin_title') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-bio-ice text-bio-navy">
        <div class="min-h-screen md:flex">
            <aside class="md:w-72 bg-bio-navy text-bio-white md:min-h-screen">
                <div class="px-6 py-6 border-b border-white/10">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('images/logo.svg') }}" alt="{{ __('messages.brand') }}" class="h-11 w-auto">
                    </a>
                    <p class="mt-3 text-xs text-bio-ice/70">{{ __('messages.admin_panel') }}</p>
                </div>
                <nav class="p-4 flex md:flex-col gap-2 text-sm font-semibold">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-bio-primary text-white' : 'hover:bg-white/10' }}">{{ __('messages.dashboard') }}</a>
                    <a href="{{ route('admin.services.index') }}" class="rounded-xl px-4 py-3 {{ request()->routeIs('admin.services.*') ? 'bg-bio-primary text-white' : 'hover:bg-white/10' }}">{{ __('messages.services_management') }}</a>
                    <a href="{{ route('admin.categories.index') }}" class="rounded-xl px-4 py-3 {{ request()->routeIs('admin.categories.*') ? 'bg-bio-primary text-white' : 'hover:bg-white/10' }}">{{ __('messages.categories') }}</a>
                    <a href="{{ route('admin.products.index') }}" class="rounded-xl px-4 py-3 {{ request()->routeIs('admin.products.*') ? 'bg-bio-primary text-white' : 'hover:bg-white/10' }}">{{ __('messages.products_management') }}</a>
                    <a href="{{ route('home') }}" class="rounded-xl px-4 py-3 hover:bg-white/10">{{ __('messages.back_to_site') }}</a>
                </nav>
            </aside>

            <div class="flex-1 min-w-0">
                <header class="bg-bio-white border-b border-bio-blue/10 px-6 py-5">
                    <h1 class="text-xl font-extrabold">@yield('heading')</h1>
                </header>
                <main class="p-6">
                    @if (session('status'))
                        <div class="mb-6 rounded-xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('status') }}</div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
