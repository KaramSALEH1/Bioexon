<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-bio-navy leading-tight">
            {{ __('messages.profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 sm:p-8 bg-bio-white shadow-sm rounded-3xl border border-bio-blue/10">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-bio-white shadow-sm rounded-3xl border border-bio-blue/10">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
