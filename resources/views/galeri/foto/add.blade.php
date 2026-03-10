@extends('components.layouts.app')

@section('title', 'Tambah Foto')

@section('content')
    <div class="w-full max-w-2xl rounded-3xl border border-slate-200 bg-white/90 p-8 shadow-lg mx-auto">
        <div class="mb-4">
            <a class="rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow"
                href="{{ url()->previous() }}">Kembali</a>
        </div>
        <h1 class="text-2xl font-semibold">Tambah Foto</h1>

        @if ($errors->any())
            <ul class="mt-4 space-y-1 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form class="mt-6 space-y-4" method="POST" action="{{ route('photos.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-2">
                <label for="JudulFoto" class="text-sm font-medium text-slate-700">Judul Foto</label>
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200"
                    type="text" id="JudulFoto" name="JudulFoto" value="{{ old('JudulFoto') }}" required>
            </div>

            <div class="space-y-2">
                <label for="DeskripsiFoto" class="text-sm font-medium text-slate-700">Deskripsi Foto</label>
                <textarea
                    class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200"
                    id="DeskripsiFoto" name="DeskripsiFoto" rows="4" required>{{ old('DeskripsiFoto') }}</textarea>
            </div>

            <div class="space-y-2">
                <label for="TanggalUnggah" class="text-sm font-medium text-slate-700">Tanggal Unggah</label>
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200"
                    type="date" id="TanggalUnggah" name="TanggalUnggah"
                    value="{{ old('TanggalUnggah', now()->toDateString()) }}" required>
            </div>

            <div class="space-y-2">
                <label for="LokasiFile" class="text-sm font-medium text-slate-700">File Foto</label>
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white"
                    type="file" id="LokasiFile" name="LokasiFile" accept="image/*" required>
            </div>

            <div class="space-y-2">
                <label for="album_id" class="text-sm font-medium text-slate-700">Pilih Album</label>
                <select
                    class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200"
                    id="album_id" name="album_id" required>
                    @foreach ($albums as $album)
                        <option value="{{ $album->id }}" @selected(old('album_id') == $album->id)>{{ $album->NamaAlbum }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:shadow">Tambah
                Foto</button>
        </form>
    </div>
@endsection
