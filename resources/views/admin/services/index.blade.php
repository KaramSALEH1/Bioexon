@extends('layouts.admin')

@section('heading', __('messages.services_management'))

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.services.create') }}" class="rounded-full bg-bio-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-bio-blue">{{ __('messages.add_service') }}</a>
    </div>
    <div class="overflow-x-auto rounded-3xl bg-bio-white border border-bio-blue/10">
        <table class="min-w-full text-sm">
            <thead class="bg-bio-ice text-bio-navy">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('messages.icon') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.title') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.description') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr class="border-t border-bio-blue/10">
                        <td class="px-4 py-3 text-xl">{{ $service->icon ?: '✚' }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $service->title }}</td>
                        <td class="px-4 py-3 max-w-md">{{ $service->description }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.services.edit', $service) }}" class="text-bio-primary font-semibold">{{ __('messages.edit') }}</a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm(@js(__('messages.confirm_delete_service')))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold">{{ __('messages.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-bio-navy/60">{{ __('messages.no_services_yet') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
