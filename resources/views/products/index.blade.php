<x-app-layout>
    <section class="bg-gradient-to-l from-bio-navy to-bio-blue text-bio-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <h1 class="text-4xl font-extrabold">{{ __('messages.products_catalog') }}</h1>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid gap-3 sm:grid-cols-3">
            <a href="{{ route('products.index') }}" class="rounded-2xl px-5 py-4 text-center font-bold {{ $activeType === '' ? 'bg-bio-navy text-white' : 'bg-bio-white text-bio-navy border border-bio-blue/10' }}">{{ __('messages.all') }}</a>
            <a href="{{ route('products.index', ['type' => 'medicine']) }}" class="rounded-2xl px-5 py-4 text-center font-bold {{ $activeType === 'medicine' ? 'bg-bio-primary text-white' : 'bg-bio-white text-bio-navy border border-bio-blue/10' }}">{{ __('messages.medicine') }}</a>
            <a href="{{ route('products.index', ['type' => 'medical_supplies']) }}" class="rounded-2xl px-5 py-4 text-center font-bold {{ $activeType === 'medical_supplies' ? 'bg-bio-cyan text-bio-darkest' : 'bg-bio-white text-bio-navy border border-bio-blue/10' }}">{{ __('messages.medical_supplies') }}</a>
        </div>

        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('products.index', $activeType !== '' ? ['type' => $activeType] : []) }}" class="rounded-full px-4 py-2 text-sm font-semibold {{ $activeCategory === '' ? 'bg-bio-primary text-white' : 'bg-bio-white text-bio-navy border border-bio-blue/10' }}">{{ __('messages.all_categories') }}</a>
            @foreach ($categories as $category)
                <a href="{{ route('products.index', array_filter(['type' => $activeType, 'category' => $category->slug])) }}" class="rounded-full px-4 py-2 text-sm font-semibold {{ $activeCategory === $category->slug ? 'bg-bio-primary text-white' : 'bg-bio-white text-bio-navy border border-bio-blue/10' }}">{{ $category->localized_name }}</a>
            @endforeach
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($products as $product)
                <a href="{{ route('products.show', $product) }}" class="rounded-3xl bg-bio-white border border-bio-blue/10 overflow-hidden hover:border-bio-primary">
                    <img src="{{ $product->image_url }}" alt="{{ $product->localized_name }}" class="h-48 w-full object-cover bg-bio-ice">
                    <div class="p-5">
                        <p class="text-xs font-semibold text-bio-primary">{{ $product->category->localized_name }}</p>
                        <h2 class="mt-2 text-lg font-bold">{{ $product->localized_name }}</h2>
                        <p class="mt-2 text-sm text-bio-navy/70">{{ __('messages.dosage_form') }} {{ $product->localized_dosage_form }}</p>
                    </div>
                </a>
            @empty
                <p class="text-bio-navy/70">{{ __('messages.no_products') }}</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $products->links() }}</div>
    </section>
</x-app-layout>
