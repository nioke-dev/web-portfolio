<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Document;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio.index', [
            'setting' => SiteSetting::first(),
            'educations' => Education::orderBy('sort_order')->get(),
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

    public function blog(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $posts = Post::where('is_published', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->orderByDesc('published_at')
            ->latest()
            ->get();

        $categories = Post::where('is_published', true)
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        return view('portfolio.blog', compact('posts', 'categories', 'search', 'category'));
    }

    public function blogDetail(string $slug)
    {
        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('portfolio.blog-detail', compact('post'));
    }
}
