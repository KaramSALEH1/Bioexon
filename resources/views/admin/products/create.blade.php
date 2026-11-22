@extends('layouts.admin')

@section('heading', __('messages.add_product'))

@section('content')
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5 rounded-3xl bg-bio-white p-6 border border-bio-blue/10">
        @csrf
        @include('admin.products._form')
        <div class="flex gap-3">
            <button type="submit" class="rounded-full bg-bio-primary px-6 py-2.5 font-bold text-white">{{ __('messages.save') }}</button>
            <a href="{{ route('admin.products.index') }}" class="rounded-full border border-bio-blue/20 px-6 py-2.5">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
