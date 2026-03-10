<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }
    }

    public function index()
    {
        $this->ensureAdmin();

        $albums = Album::with('user')
            ->withCount('foto')
            ->latest()
            ->get();

        $photos = Foto::with(['album', 'user'])
            ->latest()
            ->get();

        return view('admin.gallery', compact('albums', 'photos'));
    }

    public function destroyPhoto($id)
    {
        $this->ensureAdmin();

        $photo = Foto::findOrFail($id);

        if ($photo->LokasiFile) {
            Storage::disk('public')->delete($photo->LokasiFile);
        }

        $photo->delete();

        return redirect()->route('admin.gallery')->with('success', 'Foto berhasil dihapus.');
    }
}
