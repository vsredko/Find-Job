<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use App\Models\Job;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobController extends Controller
{

    public function index(): View
    {
        $jobs = Job::latest()
            ->with(['employer', 'tags'])
            ->paginate(5);

        return view('jobs.index', [
            'jobs' => $jobs
        ]);
    }

    public function create(): View
    {
        return view('jobs.create');
    }

    public function store(StoreJobRequest $request): RedirectResponse
    {
        $job = Auth::user()
            ->employer
            ->jobs()
            ->create($request->jobAttributes());

        if ($request->tags() ?? false) {
            $job->addTags($request->tags());
        }

        return redirect()->route('home');
    }

    public function edit(Job $job): View
    {
        return view('jobs.edit', ['job' => $job]);
    }

    public function update(UpdateJobRequest $request, Job $job): RedirectResponse
    {
        $job->update($request->jobAttributes());

        $job->deleteTags();
        if ($request->tags() ?? false) {
            $job->addTags($request->tags());
        }

        return redirect()->route('employers.show', $job->employer->id);
    }

    public function destroy(Job $job): RedirectResponse
    {
        $job->delete();

        return redirect()->route('employers.show', $job->employer->id);

    }
}
