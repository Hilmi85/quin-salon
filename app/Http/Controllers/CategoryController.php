<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\AdminTable;
use App\Support\QueryString;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        AdminTable::remember($request, 'categories');

        $search = AdminTable::search($request);
        $status = $request->query('is_active');

        $categories = Category::withCount('items')
            ->when($search, function ($query, string $search): void {
                $query->where(function ($sub) use ($search): void {
                    QueryString::whereLike($sub, 'cat_name', $search);
                    QueryString::whereLike($sub, 'slug', $search, 'or');
                    QueryString::whereLike($sub, 'description', $search, 'or');
                });
            })
            ->when(in_array($status, ['0', '1'], true), function ($query) use ($status): void {
                $query->where('is_active', (bool) (int) $status);
            })
            ->ordered()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.category.index', compact('categories'));
    }

    public function create(): View
    {
        $category = new Category([
            'is_active' => true,
            'sort_order' => (int) Category::max('sort_order') + 1,
        ]);

        return view('admin.category.form', compact('category'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        Category::create($validated);

        return AdminTable::redirect($request, 'categories.index', [], 'categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.category.form', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $this->validated($request, $category);

        $category->update($validated);

        return AdminTable::redirect($request, 'categories.index', [], 'categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        if ($category->items()->withTrashed()->exists()) {
            return AdminTable::redirect($request, 'categories.index', [], 'categories')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki item. Pindahkan atau hapus item terlebih dahulu.');
        }

        $category->delete();

        return AdminTable::redirect($request, 'categories.index', [], 'categories')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $request->merge([
            'cat_name' => Text::singleLine($request->input('cat_name')),
            'slug' => Str::slug((string) (Text::singleLine($request->input('slug')) ?: $request->input('cat_name'))),
            'description' => Text::singleLine($request->input('description')),
        ]);

        $validated = $request->validate([
            'cat_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'cat_name')->ignore($category?->id),
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('categories', 'slug')->ignore($category?->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'slug.unique' => 'Slug sudah digunakan kategori lain.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}
