<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Document;
use App\Models\Experience;
use App\Models\Project;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio.index', [
            'experiences' => Experience::orderBy('sort_order')->get(),
            'featuredProjects' => Project::where('is_featured', true)->orderBy('sort_order')->get(),
            'otherProjects' => Project::where('is_featured', false)->orderBy('sort_order')->get(),
            'certifications' => Certification::orderBy('sort_order')->take(4)->get(),
        ]);
    }

    public function project(string $slug)
    {
        $project = Project::with('documents')->where('slug', $slug)->firstOrFail();

        return view('portfolio.project', compact('project'));
    }

    public function certifications()
    {
        $certifications = Certification::orderBy('sort_order')->get();

        return view('portfolio.certifications', compact('certifications'));
    }

    public function documents()
    {
        $documents = Document::with('project')->latest()->get();

        return view('portfolio.documents', compact('documents'));
    }
}
