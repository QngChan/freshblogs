<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class ArchiveController extends Controller
{
    public function index(): View
    {
        return view('archive.index', [
            'posts' => Post::query()->published()->with(['author:id,name', 'categories:id,name,slug'])->latest('published_at')->paginate(18),
        ]);
    }
}
