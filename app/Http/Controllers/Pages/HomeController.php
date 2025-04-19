<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Tag;
use Illuminate\View\View;


class HomeController extends Controller
{
    public function __invoke(): View
    {
        $jobs = Job::latest()
            ->with(['employer', 'tags'])
            ->get();


        return view('pages.home', [
            'jobs' => $jobs->take(7),
            'featuredJobs' => $jobs->where('featured', true)->splice(0,6),
            'tags' => Tag::latest()->take(15)->get(),
        ]);
    }
}
