<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => Category::query()->withCount('posts')->orderBy('name')->paginate(20)]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::query()->create($this->validated($request));

        return back()->with('success', 'Kategori oluşturuldu.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return back()->with('success', 'Kategori güncellendi.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->posts()->exists()) {
            return back()->with('error', "“{$category->name}” kategorisinde yazı var. Önce yazıları başka bir kategoriye taşı.");
        }

        $category->delete();

        return back()->with('success', 'Kategori silindi.');
    }

    /**
     * Hatalar düzenlenen satırda gösterilsin diye her kategori kendi hata çantasını kullanır.
     *
     * @return array{name: string, slug: string, description: string|null}
     */
    private function validated(Request $request, ?Category $category = null): array
    {
        $bag = 'category'.$category?->id;
        $data = $request->validateWithBag($bag, [
            'name' => ['required', 'string', 'max:80', 'regex:/[\pL\pN]/u'],
            'description' => ['nullable', 'string', 'max:500'],
        ], ['name.regex' => 'Kategori adı en az bir harf veya rakam içermelidir.'], ['name' => 'kategori adı', 'description' => 'açıklama']);
        $slug = Str::slug($data['name']);

        if (Category::query()->where('slug', $slug)->whereKeyNot($category?->id)->exists()) {
            throw ValidationException::withMessages(['name' => 'Bu adda bir kategori zaten var.'])->errorBag($bag);
        }

        return ['name' => $data['name'], 'slug' => $slug, 'description' => $data['description'] ?? null];
    }
}
