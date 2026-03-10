@extends('components.layouts.app')

@section('title', 'Buat Album')

@section('content')
    <div class="max-w-xl rounded-3xl border border-slate-200 bg-white/90 p-8 shadow-lg">
        <div class="mb-4">
            <a class="rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:shadow"
                href="{{ url()->previous() }}">Kembali</a>
        </div>
        <h1 class="text-2xl font-semibold">Buat Album</h1>

        @if ($errors->any())
            <ul class="mt-4 space-y-1 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form class="mt-6 space-y-4" method="POST" action="{{ route('albums.store') }}">
            @csrf
            <div class="space-y-2">
                <label class="text-sm font-medium text-slate-700">Nama Album</label>
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200"
                    type="text" name="NamaAlbum" value="{{ old('NamaAlbum') }}" required>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium text-slate-700">Deskripsi</label>
                <textarea
                    class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200"
                    name="Deskripsi" rows="4" required>{{ old('Deskripsi') }}</textarea>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium text-slate-700">Tanggal Dibuat</label>
                <input
                    class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200"
                    type="date" name="TanggalDibuat" value="{{ old('TanggalDibuat') }}" required>
            </div>
            <button type="submit"
                class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:shadow">Simpan</button>
        </form>
    </div>
@endsection
