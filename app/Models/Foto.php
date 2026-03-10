<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    protected $table = 'foto';

    protected $fillable = ['JudulFoto', 'DeskripsiFoto', 'TanggalUnggah', 'LokasiFile', 'album_id', 'user_id'];

    public function album()
    {
        return $this->belongsTo(ALbum::class, 'album_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function likes()
    {
        return $this->hasMany(Like::class, 'foto_id');
    }

    public function comments()
    {
        return $this->hasMany(Komentar::class, 'foto_id');
    }
}
