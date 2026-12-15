<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->tahun)) {
                $model->tahun = date('Y');
            }
        });
    }

    protected $fillable = [
        'uuid',
        'user_id',
        'unit_id',
        'sumberdana_id',
        'bidang_id',
        'judul',
        'nomor',
        'nilai',
        'dlmhuruf',
        'tahun_anggaran',
        'status',
        'catatan',
        'file',
        'notif',
        'tahun',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function unit()
    {
        return $this->hasOne(Unit::class, 'id', 'unit_id');
    }

    public function sumberdana()
    {
        return $this->hasOne(Sumberdana::class, 'id', 'sumberdana_id');
    }

    public function bidang()
    {
        return $this->hasOne(Bidang::class, 'id', 'bidang_id');
    }

    public function checklist()
    {
        return $this->hasOne(Checklist::class, 'id', 'pengajuan_id');
    }

    public function lampiran()
    {
        return $this->hasMany(Lampiran::class);
    }

    public function syarat()
    {
        return $this->hasManyThrough(
            Syarat::class,
            Template::class,
            'sumberdana_id',
            'template_id',
            'sumberdana_id',
            'id'
        );
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class, 'sumberdana_id', 'sumberdana_id');
    }
    // public function bidang()
    // {
    //     return $this->belongsTo(Bidang::class, 'bidang_id');
    // }
}
