<div>
    <label for="title" class="block text-sm font-semibold">العنوان</label>
    <input id="title" name="title" type="text" value="{{ old('title', $service->title ?? '') }}" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('title') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="icon" class="block text-sm font-semibold">الأيقونة</label>
    <input id="icon" name="icon" type="text" value="{{ old('icon', $service->icon ?? '') }}" placeholder="🌐" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('icon') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="description" class="block text-sm font-semibold">الوصف</label>
    <textarea id="description" name="description" rows="5" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">{{ old('description', $service->description ?? '') }}</textarea>
    @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
