<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use App\Models\Komentar;
use App\Models\Like;
use Illuminate\Http\Request;

class FotoController extends Controller
{
    public function create()
    {
        $albums = Album::where('user_id', auth()->id())->get();

        return view('galeri.foto.add', compact('albums'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'JudulFoto' => 'required|string|max:255',
            'DeskripsiFoto' => 'required|string',
            'TanggalUnggah' => 'required|date',
            'LokasiFile' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'album_id' => 'required|exists:album,id',
        ]);

        $path = $request->file('LokasiFile')->store('foto', 'public');

        $foto = new Foto;
        $foto->JudulFoto = $validated['JudulFoto'];
        $foto->DeskripsiFoto = $validated['DeskripsiFoto'];
        $foto->TanggalUnggah = $validated['TanggalUnggah'];
        $foto->LokasiFile = $path;
        $foto->album_id = $validated['album_id'];
        $foto->user_id = auth()->id();
        $foto->save();

        return redirect()->route('gallery.show')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function show($id)
    {
        $foto = Foto::with(['album', 'user'])
            ->withCount('likes')
            ->findOrFail($id);

        $comments = $foto->comments()
            ->with('user')
            ->latest()
            ->get();

        $hasLiked = $foto->likes()
            ->where('user_id', auth()->id())
            ->exists();

        return view('galeri.foto.show', compact('foto', 'comments', 'hasLiked'));
    }

    public function like($id)
    {
        $foto = Foto::findOrFail($id);

        $existing = Like::where('foto_id', $foto->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing) {
            $existing->delete();
            $hasLiked = false;
        } else {
            Like::create([
                'foto_id' => $foto->id,
                'user_id' => auth()->id(),
                'TanggalLike' => now()->toDateString(),
            ]);
            $hasLiked = true;
        }

        $likesCount = $foto->likes()->count();

        if (request()->expectsJson()) {
            return response()->json([
                'likesCount' => $likesCount,
                'hasLiked' => $hasLiked,
            ]);
        }

        return back()->with('success', $hasLiked ? 'Foto disukai.' : 'Like dibatalkan.');
    }

    public function comment(Request $request, $id)
    {
        $foto = Foto::findOrFail($id);

        $validated = $request->validate([
            'IsiKomentar' => 'required|string|max:1000',
        ]);

        $comment = Komentar::create([
            'IsiKomentar' => $validated['IsiKomentar'],
            'TanggalKomentar' => now()->toDateString(),
            'foto_id' => $foto->id,
            'user_id' => auth()->id(),
        ]);

        if ($request->expectsJson()) {
            $comment->load('user');

            return response()->json([
                'comment' => [
                    'id' => $comment->id,
                    'username' => $comment->user ? $comment->user->username : 'User',
                    'date' => $comment->TanggalKomentar,
                    'text' => $comment->IsiKomentar,
                ],
            ]);
        }

        return back()->with('success', 'Komentar ditambahkan.');
    }
}
