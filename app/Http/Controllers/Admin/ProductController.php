<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()->with('category')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product,
            'categories' => Category::query()->orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, creating: true);
        $data['slug'] = $this->makeSlug($data['name'], $request->input('slug'));
        $data['image'] = $request->file('image')->store('products', 'public');

        Product::create($data);

        return redirect()->route('admin.products.index')->with('status', 'تمت إضافة المنتج.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, creating: false);
        $data['slug'] = $this->makeSlug($data['name'], $request->input('slug'), $product->id);

        if ($request->hasFile('image')) {
            $product->deleteStoredImage();
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', 'تم تحديث المنتج.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->deleteStoredImage();
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'تم حذف المنتج.');
    }

    /**
     * @return array{category_id: int, name: string, description: string, dosage_form: string}
     */
    private function validated(Request $request, bool $creating): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'description_en' => ['nullable', 'string'],
            'dosage_form' => ['required', 'string', 'max:255'],
            'dosage_form_en' => ['nullable', 'string', 'max:255'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'max:4096'],
        ], [
            'category_id.required' => 'التصنيف مطلوب.',
            'name.required' => 'اسم المنتج مطلوب.',
            'description.required' => 'وصف المنتج مطلوب.',
            'dosage_form.required' => 'الشكل الصيدلاني مطلوب.',
            'image.required' => 'صورة المنتج مطلوبة.',
            'image.image' => 'يرجى رفع ملف صورة صالح.',
        ]);

        unset($validated['slug'], $validated['image']);

        return $validated;
    }

    private function makeSlug(string $name, ?string $preferred, ?int $ignoreId = null): string
    {
        $base = Str::slug($preferred ?: $name);

        if ($base === '') {
            $base = 'product-'.Str::lower(Str::random(8));
        }

        $slug = $base;
        $suffix = 2;

        while (Product::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
