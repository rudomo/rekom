<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Unit extends Model
{
    // use HasUlids;
    protected $fillable = [
        'uuid',
        'nama',
        'tipe',
    ];

    public function user()
    {
        return $this->hasMany(User::class);
    }

    public function unitattr()
    {
        return $this->hasOne(Unitattr::class);
    }

    public function atr()
    {
        return $this->hasOne(Unitattr::class);
    }

    public function delete()
    {
        $this->user()->delete();
        return parent::delete();
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }
    // public function rekom()
    // {
    //     return $this->hasMany(Pengajuan::class);
    // }

}
