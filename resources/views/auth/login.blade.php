@extends('components.layouts.app')

@section('title', 'Sign In')

@section('content')
    <section class="flex flex-1 items-center justify-center">
        <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white/95 p-8 shadow-lg">
                        <h2 class="text-2xl font-semibold text-slate-900">Sign In</h2>
            <p class="mt-1 text-sm text-slate-500">Welcome back. Please sign in to continue.</p>

            @if ($errors->any())
                <ul class="mt-4 space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="mt-6 space-y-4" method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="space-y-2">
                    <label for="email" class="text-sm font-medium text-slate-700">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200">
                </div>
                <div class="space-y-2">
                    <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200">
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600">
                        <input type="checkbox" name="remember" id="remember" class="rounded border-slate-300">
                        Remember Me
                    </label>
                </div>
                <button type="submit"
                    class="w-full rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:shadow">
                    Sign In
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold text-orange-600 hover:underline">Register here</a>
            </p>
        </div>
    </section>
@endsection
