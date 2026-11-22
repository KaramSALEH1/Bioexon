<nav x-data="{ open: false }" class="bg-bio-darkest text-bio-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 gap-4">
            <a href="{{ route('home') }}" class="shrink-0">
                <img src="{{ asset('images/logo.svg') }}" alt="{{ __('messages.brand') }}" class="h-12 w-auto">
            </a>

            <div class="hidden md:flex items-center gap-6 text-sm font-semibold">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-bio-cyan' : 'hover:text-bio-cyan' }}">{{ __('messages.home') }}</a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'text-bio-cyan' : 'hover:text-bio-cyan' }}">{{ __('messages.products') }}</a>
                <a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.*') ? 'text-bio-cyan' : 'hover:text-bio-cyan' }}">{{ __('messages.contact') }}</a>
                @if (auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-bio-cyan px-4 py-2 text-bio-darkest hover:bg-bio-white">{{ __('messages.dashboard') }}</a>
                @endif
            </div>

            <div class="hidden md:flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('profile.edit') }}" class="hover:text-bio-cyan">{{ __('messages.profile') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-white/20 px-4 py-2 hover:border-bio-cyan hover:text-bio-cyan">{{ __('messages.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-bio-cyan">{{ __('messages.login') }}</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-bio-primary px-4 py-2 hover:bg-bio-blue">{{ __('messages.register') }}</a>
                @endauth

                @if(app()->getLocale() === 'ar')
                    <a href="{{ route('lang.switch', 'en') }}" class="text-sm font-semibold text-bio-blue hover:text-bio-primary transition px-3 py-2">English</a>
                @else
                    <a href="{{ route('lang.switch', 'ar') }}" class="text-sm font-semibold text-bio-blue hover:text-bio-primary transition font-['Cairo'] px-3 py-2">{{ __('messages.arabic') }}</a>
                @endif
            </div>

            <button @click="open = ! open" class="md:hidden inline-flex items-center justify-center p-2 rounded-md hover:bg-white/10" aria-label="{{ __('messages.menu') }}">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-white/10">
        <div class="px-4 py-3 space-y-2 text-sm font-semibold">
            <a href="{{ route('home') }}" class="block py-2">{{ __('messages.home') }}</a>
            <a href="{{ route('products.index') }}" class="block py-2">{{ __('messages.products') }}</a>
            <a href="{{ route('contact.index') }}" class="block py-2">{{ __('messages.contact') }}</a>
            @if (auth()->check() && auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" class="block py-2 text-bio-cyan">{{ __('messages.dashboard') }}</a>
            @endif
            @auth
                <a href="{{ route('profile.edit') }}" class="block py-2">{{ __('messages.profile') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="py-2">{{ __('messages.logout') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-2">{{ __('messages.login') }}</a>
                <a href="{{ route('register') }}" class="block py-2">{{ __('messages.register') }}</a>
            @endauth
        </div>
    </div>
</nav>
