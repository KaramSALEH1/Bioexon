@extends('layouts.admin')

@section('heading', 'إضافة خدمة')

@section('content')
    <form method="POST" action="{{ route('admin.services.store') }}" class="max-w-3xl space-y-5 rounded-3xl bg-bio-white p-6 border border-bio-blue/10">
        @csrf
        @include('admin.services._form')
        <div class="flex gap-3">
            <button type="submit" class="rounded-full bg-bio-primary px-6 py-2.5 font-bold text-white">حفظ</button>
            <a href="{{ route('admin.services.index') }}" class="rounded-full border border-bio-blue/20 px-6 py-2.5">إلغاء</a>
        </div>
    </form>
@endsection
