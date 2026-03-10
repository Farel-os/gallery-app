@extends('components.layouts.app')

@section('title', 'Gallery App')

@section('content')
    <section
        class="flex flex-wrap items-center justify-between gap-6 rounded-3xl bg-white/80 p-8 shadow-lg ring-1 ring-black/5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Gallery</p>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Gallery App</h1>
        </div>
        <div class="flex flex-wrap gap-3">
            <a class="rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow"
                href="{{ url()->previous() }}">Kembali</a>
            <a class="rounded-full bg-orange-500 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:shadow"
                href="{{ route('photos.create') }}">Add New Photo</a>
            <a class="rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow"
                href="{{ route('albums.create') }}">Add New Album</a>
        </div>
    </section>

    <section class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">Albums</h2>
            @if (isset($albums))
                <span class="text-sm text-slate-500">{{ $albums->count() }} total</span>
            @endif
        </div>

        @if (isset($albums) && $albums->count())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($albums as $alb)
                    <a class="block rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                        href="{{ route('albums.show', $alb->id) }}">
                        <h3 class="text-lg font-semibold text-slate-900">{{ $alb->NamaAlbum }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $alb->Deskripsi }}</p>
                        <div class="mt-4 text-xs text-slate-500">Created on {{ $alb->TanggalDibuat }}</div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white/70 p-6 text-sm text-slate-500">Belum ada
                album. Tambahkan album pertama kamu.</div>
        @endif
    </section>

    <section class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">Photos</h2>
            @if (isset($photos))
                <span class="text-sm text-slate-500">{{ $photos->count() }} total</span>
            @endif
        </div>

        @if (isset($photos) && $photos->count())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($photos as $photo)
                    <article
                        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <a href="{{ route('photos.show', $photo->id) }}">
                            <img class="h-44 w-full object-cover" src="{{ asset('storage/' . $photo->LokasiFile) }}"
                                alt="{{ $photo->JudulFoto }}">
                        </a>
                        <div class="p-5">
                            <h3 class="text-lg font-semibold">
                                <a class="hover:text-orange-600"
                                    href="{{ route('photos.show', $photo->id) }}">{{ $photo->JudulFoto }}</a>
                            </h3>
                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span
                                    class="rounded-full bg-sky-100 px-3 py-1 font-semibold text-sky-700">{{ $photo->album ? $photo->album->NamaAlbum : 'No Album' }}</span>
                                <span
                                    class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $photo->user ? $photo->user->username : 'User' }}</span>
                                <span>{{ $photo->TanggalUnggah }}</span>
                                <span>{{ $photo->likes_count ?? 0 }} likes</span>
                                <span>{{ $photo->comments_count ?? 0 }} komentar</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white/70 p-6 text-sm text-slate-500">Belum ada
                foto. Tambahkan foto favoritmu.</div>
        @endif
    </section>
@endsection
