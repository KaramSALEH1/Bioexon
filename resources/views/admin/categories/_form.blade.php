<div>
    <label for="type" class="block text-sm font-semibold">{{ __('messages.categories') }}</label>
    <select id="type" name="type" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
        <option value="medicine" @selected(old('type', $category->type ?? 'medicine') === 'medicine')>{{ __('messages.medicine') }}</option>
        <option value="medical_supplies" @selected(old('type', $category->type ?? '') === 'medical_supplies')>{{ __('messages.medical_supplies') }}</option>
    </select>
    @error('type') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="name" class="block text-sm font-semibold">{{ __('messages.arabic_name') }}</label>
    <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="name_en" class="block text-sm font-semibold">English Name</label>
    <input id="name_en" name="name_en" type="text" value="{{ old('name_en', $category->name_en ?? '') }}" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('name_en') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
