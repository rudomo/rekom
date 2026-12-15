<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sumberdana extends Model
{
    protected $fillable = [
        'nama','uuid', 'singkat', 'bg'
    ];

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }
}
