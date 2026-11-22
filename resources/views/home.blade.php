<x-app-layout>
    <section class="relative overflow-hidden bg-gradient-to-l from-bio-navy to-bio-blue text-bio-white">
        <div class="pointer-events-none absolute -top-24 -start-24 h-72 w-72 rounded-full bg-bio-cyan/20 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 -end-16 h-64 w-64 rounded-full bg-bio-primary/30 blur-3xl"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
            <p class="text-bio-cyan font-semibold mb-4">{{ __('messages.brand_full') }}</p>
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight max-w-4xl">{{ __('messages.hero_title') }}</h1>
            <p class="mt-6 max-w-2xl text-lg text-bio-ice/90 leading-8">{{ __('messages.hero_subtitle') }}</p>
            <div class="mt-10 flex flex-wrap gap-4">
                <a href="{{ route('products.index') }}" class="rounded-full bg-bio-cyan px-6 py-3 font-bold text-bio-darkest hover:bg-bio-white">{{ __('messages.browse_products') }}</a>
                <a href="{{ route('contact.index') }}" class="rounded-full border border-bio-white/40 px-6 py-3 font-bold hover:bg-white/10">{{ __('messages.contact') }}</a>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid gap-10 lg:grid-cols-2 items-center">
            <div>
                <p class="text-bio-primary font-semibold">{{ __('messages.about_title') }}</p>
                <h2 class="mt-2 text-3xl font-extrabold">{{ __('messages.about_heading') }}</h2>
                <p class="mt-4 leading-8 text-bio-navy/80">{{ __('messages.about_text') }}</p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-3xl bg-bio-white p-6 shadow-sm border border-bio-blue/10">
                    <p class="text-3xl font-extrabold text-bio-primary">{{ __('messages.aleppo') }}</p>
                    <p class="mt-2 text-sm">{{ __('messages.operational_hq') }}</p>
                </div>
                <div class="rounded-3xl bg-bio-navy p-6 text-bio-white shadow-sm">
                    <p class="text-3xl font-extrabold text-bio-cyan">GDP</p>
                    <p class="mt-2 text-sm text-bio-ice/80">{{ __('messages.supply_chain_care') }}</p>
                </div>
                <div class="rounded-3xl bg-bio-white p-6 shadow-sm border border-bio-blue/10 col-span-2">
                    <p class="font-bold">{{ __('messages.syria_aleppo') }}</p>
                    <p class="mt-2 text-sm text-bio-navy/70">contact@bioexon.org</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-bio-white border-y border-bio-blue/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-bio-primary font-semibold">{{ __('messages.services_title') }}</p>
                    <h2 class="mt-2 text-3xl font-extrabold">{{ __('messages.partners_offer') }}</h2>
                </div>
            </div>
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @forelse ($services as $service)
                    <article class="rounded-3xl border border-bio-blue/10 bg-bio-ice p-6">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-bio-white text-2xl shadow-sm">{{ $service->icon ?: '✚' }}</div>
                        <h3 class="mt-5 text-xl font-bold">{{ $service->localized_title }}</h3>
                        <p class="mt-3 text-sm leading-7 text-bio-navy/75">{{ $service->localized_description }}</p>
                    </article>
                @empty
                    <p class="text-bio-navy/70">{{ __('messages.no_services') }}</p>
                @endforelse
            </div>
        </div>
    </section>
</x-app-layout>
