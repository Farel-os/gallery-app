<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    protected $table = 'komentarfoto';
    protected $fillable = [
        'IsiKomentar',
        'TanggalKomentar',
        'foto_id',
        'user_id',
    ];

    public function foto()
    {
        return $this->belongsTo(Foto::class, 'foto_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
