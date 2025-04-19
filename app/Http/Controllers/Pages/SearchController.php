<?php

namespace App\Http\Controllers\Pages;


use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(): View
    {
        $search = request('q');

        $jobs = Job::query()
            ->with(['employer', 'tags'])
            ->where('title', 'LIKE', '%' . $search . '%')
            ->paginate(5);

        return view('pages.result', ['jobs' => $jobs, 'search' => $search]);
    }
}
