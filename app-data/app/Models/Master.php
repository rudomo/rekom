<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Master extends Model
{
    protected $fillable = [
        'nama','uuid', 'file', 'url'
    ];

    public function scopeUuid(Builder $query, $uuid): void
    {
        $query->where('uuid', $uuid);
    }
}
