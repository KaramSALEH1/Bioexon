@extends('layouts.admin')

@section('heading', 'تعديل منتج')

@section('content')
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="max-w-3xl space-y-5 rounded-3xl bg-bio-white p-6 border border-bio-blue/10">
        @csrf
        @method('PUT')
        @include('admin.products._form', ['product' => $product])
        <div class="flex gap-3">
            <button type="submit" class="rounded-full bg-bio-primary px-6 py-2.5 font-bold text-white">تحديث</button>
            <a href="{{ route('admin.products.index') }}" class="rounded-full border border-bio-blue/20 px-6 py-2.5">إلغاء</a>
        </div>
    </form>
@endsection
