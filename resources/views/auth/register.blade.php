@extends('components.layouts.app')

@section('title', 'Register')

@section('content')
    <section class="flex flex-1 items-center justify-center">
        <div class="w-full max-w-xl rounded-3xl border border-slate-200 bg-white/95 p-8 shadow-lg">
            
            <h2 class="text-2xl font-semibold text-slate-900">Create Account</h2>
            <p class="mt-1 text-sm text-slate-500">Lengkapi data di bawah untuk mulai menggunakan galeri.</p>

            @if ($errors->any())
                <ul class="mt-4 space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="mt-6 space-y-4" action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="space-y-2">
                    <label for="NamaLengkap" class="text-sm font-medium text-slate-700">Nama Lengkap</label>
                    <input type="text" name="NamaLengkap" id="NamaLengkap" value="{{ old('NamaLengkap') }}" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200">
                </div>
                <div class="space-y-2">
                    <label for="email" class="text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200">
                </div>
                <div class="space-y-2">
                    <label for="username" class="text-sm font-medium text-slate-700">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200">
                </div>
                <div class="space-y-2">
                    <label for="alamat" class="text-sm font-medium text-slate-700">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200">{{ old('alamat') }}</textarea>
                </div>
                <div class="space-y-2">
                    <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200">
                </div>
                <button type="submit"
                    class="w-full rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:shadow">
                    Register
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-orange-600 hover:underline">Login</a>
            </p>
        </div>
    </section>
@endsection
