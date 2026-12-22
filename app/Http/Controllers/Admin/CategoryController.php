<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => Category::query()->withCount('posts')->orderBy('name')->paginate(20)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:80'], 'description' => ['nullable', 'string', 'max:500']]);
        Category::query()->create([...$validated, 'slug' => Str::slug($validated['name'])]);

        return back()->with('success', 'Kategori oluşturuldu.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        abort_if($category->posts()->exists(), 422, 'Yazısı bulunan kategori silinemez.');
        $category->delete();

        return back()->with('success', 'Kategori silindi.');
    }
}
