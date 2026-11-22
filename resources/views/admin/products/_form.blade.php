<div>
    <label for="name" class="block text-sm font-semibold">{{ __('messages.name') }}</label>
    <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="name_en" class="block text-sm font-semibold">English Name</label>
    <input id="name_en" name="name_en" type="text" value="{{ old('name_en', $product->name_en ?? '') }}" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('name_en') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="slug" class="block text-sm font-semibold">{{ __('messages.slug') }}</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $product->slug ?? '') }}" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary" placeholder="amoxicillin-500">
    @error('slug') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="category_id" class="block text-sm font-semibold">{{ __('messages.category') }}</label>
    <select id="category_id" name="category_id" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
        <option value="">{{ __('messages.select_category') }}</option>
        @foreach (['medicine' => __('messages.medicine'), 'medical_supplies' => __('messages.medical_supplies')] as $type => $typeLabel)
            <optgroup label="{{ $typeLabel }}">
                @foreach ($categories->where('type', $type) as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    @error('category_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="dosage_form" class="block text-sm font-semibold">{{ __('messages.dosage_form_label') }}</label>
    <input id="dosage_form" name="dosage_form" type="text" value="{{ old('dosage_form', $product->dosage_form ?? '') }}" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('dosage_form') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="dosage_form_en" class="block text-sm font-semibold">Dosage Form (English)</label>
    <input id="dosage_form_en" name="dosage_form_en" type="text" value="{{ old('dosage_form_en', $product->dosage_form_en ?? '') }}" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('dosage_form_en') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="description" class="block text-sm font-semibold">{{ __('messages.description') }}</label>
    <textarea id="description" name="description" rows="5" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="description_en" class="block text-sm font-semibold">English Description</label>
    <textarea id="description_en" name="description_en" rows="5" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">{{ old('description_en', $product->description_en ?? '') }}</textarea>
    @error('description_en') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="image" class="block text-sm font-semibold">{{ __('messages.image') }}</label>
    @if ($product->exists)
        <img src="{{ $product->image_url }}" alt="" class="mt-3 h-28 w-28 rounded-xl object-cover">
    @endif
    <input id="image" name="image" type="file" accept="image/*" @unless ($product->exists) required @endunless class="mt-2 block w-full text-sm">
    @error('image') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
