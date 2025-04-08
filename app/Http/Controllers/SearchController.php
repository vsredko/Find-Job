<?php

namespace App\Http\Controllers;


use App\Models\Job;

class SearchController extends Controller
{
    public function __invoke()
    {
        $search = request('q');

        $jobs = Job::query()
            ->with(['employer', 'tags'])
            ->where('title', 'LIKE', '%' . $search . '%')
            ->get();

        return view('result', ['jobs' => $jobs, 'search' => $search]);
    }
}
