<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Tool;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'tools' => Tool::ordered()->get(),
            'caseStudies' => Project::published()->caseStudies()->ordered()->get(),
            'projects' => Project::published()->notCaseStudies()->where('featured', true)->ordered()->take(6)->get(),
            'posts' => Post::published()->latestFirst()->take(3)->get(),
            'testimonials' => Testimonial::ordered()->get(),
        ]);
    }
}
