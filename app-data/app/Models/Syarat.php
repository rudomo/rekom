<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Syarat extends Model
{
    protected $fillable = [
        'nama','template_id', 'id'
    ];

    public function lampiran()
    {
        return $this->hasOne(Lampiran::class);
    }
}
