<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ALbum extends Model
{
    protected $table = 'album';

    protected $fillable = ['NamaAlbum', 'Deskripsi', 'TanggalDibuat', 'user_id'];

    public function foto()
    {
        return $this->hasMany(Foto::class, 'album_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
