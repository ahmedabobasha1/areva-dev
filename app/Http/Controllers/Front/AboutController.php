<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\Award;
use App\Models\Stat;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $page = AboutPage::current();

        return view('front.about', [
            'page' => $page,
            'seoModel' => $page,
            'stats' => Stat::active()->orderBy('sort_order')->get(),
            'awards' => Award::active()->orderBy('sort_order')->get(),
        ]);
    }
}
