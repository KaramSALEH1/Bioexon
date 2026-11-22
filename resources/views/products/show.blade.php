<x-app-layout>
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-bio-primary">{{ __('messages.back_to_products') }}</a>
        <div class="mt-6 grid gap-8 lg:grid-cols-2 items-start">
            <img src="{{ $product->image_url }}" alt="{{ $product->localized_name }}" class="w-full rounded-3xl bg-bio-white border border-bio-blue/10 object-cover">
            <div>
                <p class="text-sm font-semibold text-bio-primary">{{ $product->category->localized_name }}</p>
                <h1 class="mt-2 text-4xl font-extrabold">{{ $product->localized_name }}</h1>
                <p class="mt-4 inline-flex rounded-full bg-bio-white px-4 py-2 text-sm border border-bio-blue/10">{{ __('messages.dosage_form') }} {{ $product->localized_dosage_form }}</p>
                <p class="mt-6 leading-8 text-bio-navy/80">{{ $product->localized_description }}</p>
                <a href="{{ route('contact.index') }}" class="mt-8 inline-flex rounded-full bg-bio-primary px-6 py-3 font-bold text-white hover:bg-bio-blue">{{ __('messages.supply_inquiry') }}</a>
            </div>
        </div>
    </section>
</x-app-layout>
