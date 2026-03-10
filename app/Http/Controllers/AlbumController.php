<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::where('user_id', auth()->id())->get();
        $photos = Foto::with(['album', 'user'])
            ->withCount(['likes', 'comments'])
            ->latest()
            ->get();

        return view('galeri.show', compact('albums', 'photos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('galeri.album.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'required|string',
            'TanggalDibuat' => 'required|date',
        ]);

        $album = new Album;
        $album->NamaAlbum = $validated['NamaAlbum'];
        $album->Deskripsi = $validated['Deskripsi'];
        $album->TanggalDibuat = $validated['TanggalDibuat'];
        $album->user_id = auth()->id();
        $album->save();

        return redirect()->route('gallery.show')->with('success', 'Album berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $album = Album::with('user')
            ->where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();

        $photos = Foto::with(['album', 'user'])
            ->withCount(['likes', 'comments'])
            ->where('album_id', $album->id)
            ->latest()
            ->get();

        return view('galeri.album.show', compact('album', 'photos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
