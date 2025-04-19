<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use App\Models\Job;

use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployerController extends Controller
{
    public function index(): View
    {
        $employers = Employer::latest()
            ->with(['jobs'])
            ->paginate(5);

        return view('employers.index', [
            'employers' => $employers
        ]);
    }

    public function show(Employer $employer): View
    {
        $jobs = Job::latest()
            ->with(['employer', 'tags'])
            ->where('employer_id', $employer->id)
            ->paginate(5);

        return view('employers.show', ['jobs' => $jobs, 'employer' => $employer]);
    }
}
