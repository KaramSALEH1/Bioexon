@extends('layouts.admin')

@section('heading', __('messages.dashboard'))

@section('content')
    <div class="grid gap-4 sm:grid-cols-3">
        <a href="{{ route('admin.services.index') }}" class="rounded-3xl bg-bio-white p-6 border border-bio-blue/10">
            <p class="text-sm text-bio-navy/60">{{ __('messages.services') }}</p>
            <p class="mt-2 text-3xl font-extrabold text-bio-primary">{{ $servicesCount }}</p>
            <p class="mt-3 text-sm font-semibold">{{ __('messages.services_management') }}</p>
        </a>
        <a href="{{ route('admin.products.index') }}" class="rounded-3xl bg-bio-white p-6 border border-bio-blue/10">
            <p class="text-sm text-bio-navy/60">{{ __('messages.products') }}</p>
            <p class="mt-2 text-3xl font-extrabold text-bio-primary">{{ $productsCount }}</p>
            <p class="mt-3 text-sm font-semibold">{{ __('messages.products_management') }}</p>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="rounded-3xl bg-bio-navy p-6 text-bio-white">
            <p class="text-sm text-bio-ice/70">{{ __('messages.categories') }}</p>
            <p class="mt-2 text-3xl font-extrabold text-bio-cyan">{{ $categoriesCount }}</p>
            <p class="mt-3 text-sm font-semibold">{{ __('messages.categories') }}</p>
        </a>
    </div>
@endsection
