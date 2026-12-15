<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unitattr extends Model
{
    // use HasFactory;
    protected $fillable = [
        'unit_id',
        'uuid',
        'alamat',
        'kodepos',
        'telp',
        'website',
        'email',
        'kepala',
        'kode',
        'pangkat',
        'nip',
        'st_kepala',
    ];
}
