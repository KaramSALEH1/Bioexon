<x-app-layout>
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <p class="text-bio-primary font-semibold">{{ __('messages.contact_title') }}</p>
        <h1 class="mt-2 text-4xl font-extrabold">{{ __('messages.contact_title') }}</h1>
        <p class="mt-4 rounded-2xl bg-bio-white border border-bio-cyan/30 px-4 py-3 text-sm leading-7">{{ __('messages.contact_note') }}</p>

        @if (session('status'))
            <div class="mt-6 rounded-2xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('status') }}</div>
        @endif

        <div class="mt-8 grid gap-6 lg:grid-cols-5">
            <form method="POST" action="{{ route('contact.send') }}" class="lg:col-span-3 space-y-5 rounded-3xl bg-bio-white p-6 shadow-sm border border-bio-blue/10">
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
                    <textarea id="message" name="message" rows="6" maxlength="1000" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="rounded-full bg-bio-primary px-6 py-3 font-bold text-white hover:bg-bio-blue">{{ __('messages.send') }}</button>
            </form>

            <aside class="lg:col-span-2 rounded-3xl bg-bio-navy text-bio-white p-6 shadow-sm">
                <h2 class="text-xl font-extrabold">{{ __('messages.contact_title') }}</h2>
                <ul class="mt-6 space-y-5 text-sm">
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-bio-cyan">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11z"/>
                                <circle cx="12" cy="10" r="2.5" fill="currentColor" stroke="none"/>
                            </svg>
                        </span>
                        <span>
                            <span class="block text-bio-ice/70">{{ __('messages.location') }}</span>
                            <span class="font-semibold">{{ __('messages.syria_aleppo') }}</span>
                        </span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-bio-cyan">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h3l1.5 4-2 1.2a12 12 0 0 0 6.3 6.3L17 12.5 21 14v3a2 2 0 0 1-2.2 2A17 17 0 0 1 5 5.2 2 2 0 0 1 7 3z"/>
                            </svg>
                        </span>
                        <span>
                            <span class="block text-bio-ice/70">{{ __('messages.phone') }}</span>
                            <a href="tel:+963994000309" class="font-semibold hover:text-bio-cyan" dir="ltr">+963 994 000 309</a>
                        </span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-bio-cyan">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/>
                            </svg>
                        </span>
                        <span>
                            <span class="block text-bio-ice/70">{{ __('messages.email') }}</span>
                            <a href="mailto:contact@bioexon.org" class="font-semibold hover:text-bio-cyan">contact@bioexon.org</a>
                        </span>
                    </li>
                </ul>
                <div class="mt-8 flex gap-3">
                    <a href="#" aria-label="{{ __('messages.instagram') }}" class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 hover:bg-bio-cyan hover:text-bio-darkest">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="4" y="4" width="16" height="16" rx="4"/>
                            <circle cx="12" cy="12" r="3.5"/>
                            <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="{{ __('messages.facebook') }}" class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 hover:bg-bio-cyan hover:text-bio-darkest">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M14.5 8.5V6.8c0-.7.5-1 1.2-1H17V3h-2.1C12.4 3 11 4.4 11 6.6v1.9H9v2.7h2V21h3.5v-9.8h2.3l.4-2.7h-2.7z"/>
                        </svg>
                    </a>
                </div>
            </aside>
        </div>
    </section>
</x-app-layout>
