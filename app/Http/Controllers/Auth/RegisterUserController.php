<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterUserRequest;
use App\Models\Employer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');

    }

    public function store(RegisterUserRequest $request): RedirectResponse
    {
        $user = User::create($request->userAttributes());

        $user->employer()->create([
            'name' => $request->employerAttributes()['name'],
            'logo' => Employer::storeLogo($request->employerAttributes()['logo']),
        ]);

        Auth::login($user);

        return redirect()->route('home');
    }
}
