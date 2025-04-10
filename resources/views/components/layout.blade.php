<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pixel Position</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black text-white font-hanken-grotesk min-h-[100dvh]">
<div class="px-10">
    <nav class="flex justify-between items-center py-4 border-b border-white/20">
        <div class="">
            <a href="/">
                <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="logo">
            </a>
        </div>

        <div class="ml-12 space-x-10 font-bold text-xl">
            <a href="" class="hover:text-blue-400">Jobs</a>
            <a href="" class="hover:text-blue-400">Companies</a>
            <a href="/about" class="hover:text-blue-400">About</a>
        </div>

        <div class="">
            @auth
                <div class="space-x-6 font-bold flex">
                    <a href="/jobs/create" class="hover:text-blue-400">Post a Job</a>

                    <form method="POST" action="/logout">
                        @csrf
                        @method('DELETE')
                        <button>Log Out</button>
                    </form>
                </div>
            @endauth

            @guest
                <div class="space-x-6 font-bold ">
                    <a href="/login" class="hover:text-blue-400">Log In</a>
                    <a href="/register" class="hover:text-blue-400">Sign Up</a>
                </div>
            @endguest
        </div>

    </nav>

    <main class="mt-10 max-w-[986px] mx-auto pb-10 min-h-[calc(100vh-15rem)]">
        {{ $slot }}
    </main>

    <footer class="pt-12 pb-10 border-t border-white/20">
        <div class="text-center text-white/15">
            <p>Work is not a wolf, work is work, and walk is walk. And a wolf is a wolf...</p>
        </div>
    </footer>
</div>
</body>
</html>
