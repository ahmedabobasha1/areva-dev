<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()->latest('published_at')->paginate(9);

        return view('front.media.index', [
            'posts' => $posts,
            'seoTitle' => __('Media'),
        ]);
    }

    public function show(string $locale, string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        return view('front.media.show', [
            'post' => $post,
            'seoModel' => $post,
            'recent' => Post::published()
                ->where('id', '!=', $post->id)
                ->latest('published_at')
                ->take(5)
                ->get(),
        ]);
    }
}
