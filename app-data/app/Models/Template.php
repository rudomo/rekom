<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Template extends Model
{
    protected $fillable = [
        'uuid',
        'nama',
        'sumberdana_id',
        'master_id',
        'paragrafatas',
        'paragrafbawah',
        'file',
        'url',
        'ver1',
        'jab1',
        'ver2',
        'jab2'
    ];

    public function syarat()
    {
        return $this->hasMany(Syarat::class);
    }

    public function sumber()
    {
        return $this->belongsTo(Sumberdana::class, 'sumberdana_id');
    }

    public function master()
    {
        return $this->belongsTo(Master::class, 'master_id');
    }

    public function scopeUuid(Builder $query, $uuid): void
    {
        $query->where('uuid', $uuid);
    }
}
