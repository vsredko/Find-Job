<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Find Job</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

{{--    <script src="https://cdn.tailwindcss.com"></script>--}}
{{--    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>--}}
</head>

<body class="bg-black text-white font-hanken-grotesk min-h-[100dvh]">
<div class="px-10">
    <nav class="grid grid-cols-3 items-center py-4 border-b border-white/20">
        <div class="flex justify-start">
            <a href="{{  route('home') }}">
                <img width="93px" src="{{ Vite::asset('resources/images/logo.svg') }}" alt="Find Job"
                     class="hover:shadow-2xl shadow-blue-400 duration-400">
            </a>
        </div>

        <div class="flex justify-center space-x-10 font-bold text-xl">
            <a href="{{ route('jobs.index') }}" class="hover:text-blue-400 hover:shadow-2xl shadow-blue-400 duration-400">
                Jobs
            </a>

            <a href="{{ route('employers.index') }}" class="hover:text-blue-400 hover:shadow-2xl shadow-blue-400 duration-400">
                Employers
            </a>

            <a href="{{ route('about') }}" class="hover:text-blue-400 hover:shadow-2xl shadow-blue-400 duration-400">
                About
            </a>
        </div>

        <div class="flex justify-end">
            @auth
                <div class="flex space-x-6 font-bold items-center">
                    <x-dropdown align="right" width="w-40">
                        <x-slot name="trigger">
                            <button class="flex items-center px-3 py-2  font-bold hover:text-blue-400 focus:outline-none transition ease-in-out duration-150">
                                <img width="29" height="29" src="{{ asset(Auth::user()->employer->logo) }}" alt="" class="rounded-xl mr-2">

                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('employers.show', Auth::user()->employer->id)">
                                My Jobs
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('jobs.create')">
                                Post a Job
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                @method('DELETE')

                                <x-dropdown-link :href="route('logout')" class="text-red-500"
                                                 onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @endauth

            @guest
                <div class="space-x-6 font-bold ">
                    <a href="{{ route('login') }}" class="hover:text-blue-400 hover:shadow-2xl shadow-blue-400 duration-400">
                        Log In
                    </a>

                    <a href="{{ route('register') }}" class="hover:text-blue-400 hover:shadow-2xl shadow-blue-400 duration-400">
                        Sign Up
                    </a>
                </div>
            @endguest
        </div>

    </nav>

    <main class="mt-10 max-w-[986px] mx-auto pb-10 min-h-[calc(100vh-15rem)]">
        {{ $slot }}
    </main>

    <footer class="pt-14 pb-10 border-t border-white/20">
        <div class="text-center text-white/15">
            <p>Work is not a wolf, work is work, and walk is walk. And a wolf is a wolf...</p>
        </div>
    </footer>
</div>
</body>
</html>
