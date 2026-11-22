<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->withCount('products')->orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'category' => new Category(['type' => 'medicine']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->makeSlug($data['name_en'] ?? null, $data['name']);

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('status', 'تمت إضافة التصنيف.');
    }

    public function show(Category $category): RedirectResponse
    {
        return redirect()->route('admin.categories.edit', $category);
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->makeSlug($data['name_en'] ?? null, $data['name'], $category->id);

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('status', 'تم تحديث التصنيف.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'تم حذف التصنيف.');
    }

    /**
     * @return array{type: string, name: string, name_en: ?string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(['medicine', 'medical_supplies'])],
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
        ], [
            'type.required' => 'التصنيف الرئيسي مطلوب.',
            'name.required' => 'الاسم العربي مطلوب.',
        ]);
    }

    private function makeSlug(?string $nameEn, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($nameEn ?: $name);

        if ($base === '') {
            $existing = $ignoreId ? Category::query()->find($ignoreId) : null;
            $base = $existing?->slug ?: 'category-'.Str::lower(Str::random(8));
        }

        $slug = $base;
        $suffix = 2;

        while (Category::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
