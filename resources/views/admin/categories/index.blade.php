@extends('layouts.admin')

@section('heading', __('messages.categories'))

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.categories.create') }}" class="rounded-full bg-bio-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-bio-blue">{{ __('messages.add_category') }}</a>
    </div>
    <div class="overflow-x-auto rounded-3xl bg-bio-white border border-bio-blue/10">
        <table class="min-w-full text-sm">
            <thead class="bg-bio-ice">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('messages.medicine') }} / {{ __('messages.medical_supplies') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.arabic_name') }}</th>
                    <th class="px-4 py-3 text-start">English Name</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.products') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-t border-bio-blue/10">
                        <td class="px-4 py-3">{{ $category->type === 'medical_supplies' ? __('messages.medical_supplies') : __('messages.medicine') }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $category->name }}</td>
                        <td class="px-4 py-3">{{ $category->name_en ?: '—' }}</td>
                        <td class="px-4 py-3">{{ $category->products_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-bio-primary font-semibold">{{ __('messages.edit') }}</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm(@js(__('messages.confirm_delete_category')))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold">{{ __('messages.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-bio-navy/60">{{ __('messages.no_categories') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
