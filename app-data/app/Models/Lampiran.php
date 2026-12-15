<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lampiran extends Model
{
    protected $fillable = [
        'uuid','pengajuan_id', 'nama', 'file', 'status', 'syarat_id', 'catatan'
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    // public function owner()
    // {
    //     return $this->hasOneThrough
    // }
}
