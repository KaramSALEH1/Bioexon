@extends('layouts.admin')

@section('heading', __('messages.products_management'))

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.products.create') }}" class="rounded-full bg-bio-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-bio-blue">{{ __('messages.add_product') }}</a>
    </div>
    <div class="overflow-x-auto rounded-3xl bg-bio-white border border-bio-blue/10">
        <table class="min-w-full text-sm">
            <thead class="bg-bio-ice">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('messages.image') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.name') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.category') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.dosage_form_label') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-t border-bio-blue/10">
                        <td class="px-4 py-3"><img src="{{ $product->image_url }}" alt="" class="h-12 w-12 rounded-lg object-cover"></td>
                        <td class="px-4 py-3 font-semibold">{{ $product->name }}</td>
                        <td class="px-4 py-3">{{ $product->category->name }}</td>
                        <td class="px-4 py-3">{{ $product->dosage_form }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-bio-primary font-semibold">{{ __('messages.edit') }}</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm(@js(__('messages.confirm_delete_product')))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold">{{ __('messages.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-bio-navy/60">{{ __('messages.no_products_yet') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
@endsection
