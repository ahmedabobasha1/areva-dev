<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ContactPage;
use App\Models\Faq;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $page = ContactPage::current();

        return view('front.contact', [
            'page' => $page,
            'seoModel' => $page,
            'faqs' => Faq::active()->placement('contact')->orderBy('sort_order')->get(),
        ]);
    }
}
