<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $table = 'likefoto';
    protected $fillable = [
        'foto_id',
        'user_id',
        'TanggalLike',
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
