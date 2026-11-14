<x-app-layout>
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <p class="text-bio-primary font-semibold">{{ __('messages.contact_title') }}</p>
        <h1 class="mt-2 text-4xl font-extrabold">راسل فريق بيوكسون</h1>
        <p class="mt-4 rounded-2xl bg-bio-white border border-bio-cyan/30 px-4 py-3 text-sm leading-7">{{ __('messages.contact_note') }}</p>

        @if (session('status'))
            <div class="mt-6 rounded-2xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('contact.send') }}" class="mt-8 space-y-5 rounded-3xl bg-bio-white p-6 shadow-sm border border-bio-blue/10">
            @csrf
            <div>
                <label for="subject" class="block text-sm font-semibold">{{ __('messages.subject') }}</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
                @error('subject')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="message" class="block text-sm font-semibold">{{ __('messages.message') }}</label>
                <textarea id="message" name="message" rows="6" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">{{ old('message') }}</textarea>
                @error('message')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="rounded-full bg-bio-primary px-6 py-3 font-bold text-white hover:bg-bio-blue">{{ __('messages.send') }}</button>
        </form>
    </section>
</x-app-layout>
