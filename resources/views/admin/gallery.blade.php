@extends('components.layouts.app')

@section('title', 'Admin Gallery')

@section('content')
    <section
        class="flex flex-wrap items-center justify-between gap-6 rounded-3xl bg-white/80 p-8 shadow-lg ring-1 ring-black/5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Admin</p>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Semua Galeri</h1>
            <p class="mt-2 text-sm text-slate-600">Kelola semua album dan foto pengguna.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a class="rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow"
                href="{{ route('gallery.show') }}">Kembali ke Gallery</a>
        </div>
    </section>

    @if (session('success'))
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <section class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">Albums</h2>
            <span class="text-sm text-slate-500">{{ $albums->count() }} total</span>
        </div>

        @if ($albums->count())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($albums as $album)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900">{{ $album->NamaAlbum }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $album->Deskripsi }}</p>
                        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                            <span
                                class="rounded-full bg-sky-100 px-3 py-1 font-semibold text-sky-700">{{ $album->user ? $album->user->username : 'User' }}</span>
                            <span>{{ $album->foto_count }} foto</span>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white/70 p-6 text-sm text-slate-500">
                Belum ada album.
            </div>
        @endif
    </section>

    <section class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">Photos</h2>
            <span class="text-sm text-slate-500">{{ $photos->count() }} total</span>
        </div>

        @if ($photos->count())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($photos as $photo)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <img class="h-44 w-full object-cover" src="{{ asset('storage/' . $photo->LokasiFile) }}"
                            alt="{{ $photo->JudulFoto }}">
                        <div class="space-y-3 p-5">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $photo->JudulFoto }}</h3>
                                <p class="mt-1 text-xs text-slate-500">{{ $photo->DeskripsiFoto }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span
                                    class="rounded-full bg-sky-100 px-3 py-1 font-semibold text-sky-700">{{ $photo->album ? $photo->album->NamaAlbum : 'No Album' }}</span>
                                <span
                                    class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $photo->user ? $photo->user->username : 'User' }}</span>
                            </div>
                            <form method="POST" action="{{ route('admin.photos.destroy', $photo->id) }}"
                                onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                                    Hapus Foto
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white/70 p-6 text-sm text-slate-500">
                Belum ada foto.
            </div>
        @endif
    </section>
@endsection
