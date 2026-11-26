<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\HomePage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Stat;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $page = HomePage::current();

        return view('front.home', [
            'page' => $page,
            'seoModel' => $page,
            'stats' => Stat::active()->orderBy('sort_order')->get(),
            'awards' => Award::active()->orderBy('sort_order')->get(),
            'projects' => Project::published()->featured()->orderBy('sort_order')->take(4)->get(),
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
        ]);
    }
}
