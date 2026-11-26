<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\CareerPage;
use App\Models\JobOpening;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(): View
    {
        $page = CareerPage::current();

        return view('front.career', [
            'page' => $page,
            'seoModel' => $page,
            'jobs' => JobOpening::active()->orderBy('sort_order')->get(),
        ]);
    }
}
