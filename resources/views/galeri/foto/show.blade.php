@extends('components.layouts.app')

@section('title', 'Foto')

@section('content')
    <div class="mb-4">
        <a class="rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow"
            href="{{ url()->previous() }}">Kembali</a>
    </div>

    @if (isset($foto))
        <div class="grid gap-8 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <div class="space-y-4">
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <img class="h-105 w-full object-cover" src="{{ asset('storage/' . $foto->LokasiFile) }}"
                        alt="{{ $foto->JudulFoto }}">
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h1 class="text-2xl font-semibold">{{ $foto->JudulFoto }}</h1>
                    <p class="mt-2 text-sm text-slate-600">{{ $foto->DeskripsiFoto }}</p>
                    <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500">
                        <span
                            class="rounded-full bg-sky-100 px-3 py-1 font-semibold text-sky-700">{{ $foto->album ? $foto->album->NamaAlbum : 'No Album' }}</span>
                        <span
                            class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $foto->user ? $foto->user->username : 'User' }}</span>
                        <span>{{ $foto->TanggalUnggah }}</span>
                        <span data-likes-count>{{ $foto->likes_count ?? 0 }} likes</span>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                @if ($errors->any())
                    <ul class="rounded-2xl border border-red-100 bg-red-50 p-4 text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                @auth
                    <form method="POST" action="{{ route('photos.like', $foto->id) }}" data-like-form>
                        @csrf
                        <button type="submit" data-like-button
                            class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 transition hover:text-orange-600">
                            <svg class="h-5 w-5" data-like-icon viewBox="0 0 24 24"
                                fill="{{ $hasLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg>
                            <span data-like-text>{{ $hasLiked ? 'Unlike' : 'Like' }}</span>
                        </button>
                    </form>

                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold">Tambah Komentar</h3>
                        <form class="mt-4 space-y-3" method="POST" action="{{ route('photos.comment', $foto->id) }}"
                            data-comment-form>
                            @csrf
                            <textarea
                                class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200 max-h-32 overflow-y-auto"
                                name="IsiKomentar" rows="3" required data-comment-input>{{ old('IsiKomentar') }}</textarea>
                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-full bg-orange-500 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:shadow">Kirim</button>
                        </form>
                    </div>
                @else
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600">
                        <a class="font-semibold text-orange-600 hover:underline" href="{{ route('login') }}">Login</a>
                        untuk like dan komentar.
                    </div>
                @endauth

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold">Komentar</h3>
                    @if (isset($comments) && $comments->count())
                        <ul class="mt-4 space-y-4" data-comment-list>
                            @foreach ($comments as $comment)
                                <li class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                    <div class="flex items-center justify-between text-xs text-slate-500">
                                        <strong
                                            class="text-slate-700">{{ $comment->user ? $comment->user->username : 'User' }}</strong>
                                        <span>{{ $comment->TanggalKomentar }}</span>
                                    </div>
                                    <p class="mt-2 text-sm text-slate-700">{{ $comment->IsiKomentar }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-sm text-slate-500" data-comment-empty>Belum ada komentar.</p>
                        <ul class="mt-4 space-y-4" data-comment-list></ul>
                    @endif
                </div>
            </div>
        </div>
    @else
        <p class="text-sm text-slate-600">Foto not found.</p>
    @endif
@endsection
