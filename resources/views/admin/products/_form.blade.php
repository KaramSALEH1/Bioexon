<div>
    <label for="name" class="block text-sm font-semibold">الاسم</label>
    <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="slug" class="block text-sm font-semibold">المعرّف اللاتيني</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $product->slug ?? '') }}" class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary" placeholder="amoxicillin-500">
    @error('slug') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="category_id" class="block text-sm font-semibold">التصنيف</label>
    <select id="category_id" name="category_id" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
        <option value="">اختر تصنيفاً</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    @error('category_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="dosage_form" class="block text-sm font-semibold">الشكل الصيدلاني</label>
    <input id="dosage_form" name="dosage_form" type="text" value="{{ old('dosage_form', $product->dosage_form ?? '') }}" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">
    @error('dosage_form') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="description" class="block text-sm font-semibold">الوصف</label>
    <textarea id="description" name="description" rows="5" required class="mt-2 w-full rounded-xl border-bio-blue/20 focus:border-bio-primary focus:ring-bio-primary">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="image" class="block text-sm font-semibold">الصورة</label>
    @if ($product->exists)
        <img src="{{ $product->image_url }}" alt="" class="mt-3 h-28 w-28 rounded-xl object-cover">
    @endif
    <input id="image" name="image" type="file" accept="image/*" @unless ($product->exists) required @endunless class="mt-2 block w-full text-sm">
    @error('image') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
