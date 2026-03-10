<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Gallery App')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-linear-to-br from-amber-50 via-sky-50 to-orange-50 text-slate-900">
    <div class="mx-auto flex min-h-screen max-w-6xl flex-col px-6 py-8">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span
                    class="grid h-10 w-10 place-items-center rounded-xl bg-slate-900 text-lg font-bold text-white">G</span>
                <span class="text-2xl font-semibold tracking-tight">Gallery App</span>
            </div>
            @auth
                <div class="flex items-center gap-3">
                    @if (auth()->user()->role === 'admin')
                        <a class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow"
                            href="{{ route('admin.gallery') }}">
                            Admin
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow"
                            type="submit">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </header>

        <main class="flex flex-1 flex-col gap-8">
            @yield('content')
        </main>
    </div>
</body>

</html>
