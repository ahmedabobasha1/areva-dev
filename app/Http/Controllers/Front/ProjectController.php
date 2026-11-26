<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::published()->orderBy('sort_order')->paginate(12);

        return view('front.projects.index', [
            'projects' => $projects,
            'seoTitle' => __('Projects'),
        ]);
    }

    public function show(string $locale, string $slug): View
    {
        $project = Project::published()->where('slug', $slug)->firstOrFail();

        $faqs = Faq::active()->placement('project')->orderBy('sort_order')->get();

        if ($faqs->isEmpty()) {
            $faqs = Faq::active()->placement('contact')->orderBy('sort_order')->get();
        }

        return view('front.projects.show', [
            'project' => $project,
            'seoModel' => $project,
            'faqs' => $faqs,
            'related' => Project::published()
                ->where('id', '!=', $project->id)
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
        ]);
    }
}
