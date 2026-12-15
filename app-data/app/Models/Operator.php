<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    protected $fillable = [
        'sumberdana_id','uuid', 'user_id', 'id'
    ];

    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'user_id');
    // }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class, 'sumberdana_id', 'sumberdana_id');
    }
}
