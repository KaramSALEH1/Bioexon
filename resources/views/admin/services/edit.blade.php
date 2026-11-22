@extends('layouts.admin')

@section('heading', __('messages.edit_service'))

@section('content')
    <form method="POST" action="{{ route('admin.services.update', $service) }}" class="max-w-3xl space-y-5 rounded-3xl bg-bio-white p-6 border border-bio-blue/10">
        @csrf
        @method('PUT')
        @include('admin.services._form', ['service' => $service])
        <div class="flex gap-3">
            <button type="submit" class="rounded-full bg-bio-primary px-6 py-2.5 font-bold text-white">{{ __('messages.update') }}</button>
            <a href="{{ route('admin.services.index') }}" class="rounded-full border border-bio-blue/20 px-6 py-2.5">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
