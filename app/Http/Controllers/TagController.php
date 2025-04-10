<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function __invoke(Tag $tag)
    {
        $search = $tag->name;

        $jobs = $tag->jobs()->with(['employer', 'tags'])->paginate(5);

        return view('result', ['jobs' => $jobs, 'search' => $search]);
    }
}
