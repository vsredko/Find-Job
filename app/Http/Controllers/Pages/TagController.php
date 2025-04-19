<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\View\View;

class TagController extends Controller
{
    public function __invoke(Tag $tag): View
    {
        $search = $tag->name;

        $jobs = $tag->jobs()->with(['employer', 'tags'])->paginate(5);

        return view('pages.result', ['jobs' => $jobs, 'search' => $search]);
    }
}
