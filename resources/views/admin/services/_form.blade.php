<div>
    <label for="title" class="block text-sm font-semibold">{{ __('messages.title') }}</label>
    <input id="title" name="title" type="text" value="{{ old('title', $service->title ?? '') }}" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('title') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="title_en" class="block text-sm font-semibold">English Title</label>
    <input id="title_en" name="title_en" type="text" value="{{ old('title_en', $service->title_en ?? '') }}" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('title_en') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="icon" class="block text-sm font-semibold">{{ __('messages.icon') }}</label>
    <input id="icon" name="icon" type="text" value="{{ old('icon', $service->icon ?? '') }}" placeholder="🌐" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('icon') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="description" class="block text-sm font-semibold">{{ __('messages.description') }}</label>
    <textarea id="description" name="description" rows="5" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">{{ old('description', $service->description ?? '') }}</textarea>
    @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="description_en" class="block text-sm font-semibold">English Description</label>
    <textarea id="description_en" name="description_en" rows="5" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">{{ old('description_en', $service->description_en ?? '') }}</textarea>
    @error('description_en') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
