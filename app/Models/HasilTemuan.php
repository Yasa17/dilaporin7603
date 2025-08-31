<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilTemuan extends Model
{
    use HasFactory;

    protected $table = 'hasil_temuan';

    protected $fillable = [
        'sppd_id',
        'keterangan',
        'solusi'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relationship dengan SPPD
     */
    public function sppd()
    {
        return $this->belongsTo(Sppd::class, 'sppd_id', 'id');
    }

    /**
     * Scope untuk filter berdasarkan SPPD
     */
    public function scopeBySppd($query, $sppdId)
    {
        return $query->where('sppd_id', $sppdId);
    }

    /**
     * Accessor untuk mendapatkan keterangan yang sudah di-trim
     */
    public function getKeteranganAttribute($value)
    {
        return trim($value);
    }

    /**
     * Mutator untuk menyimpan keterangan yang sudah di-trim
     */
    public function setKeteranganAttribute($value)
    {
        $this->attributes['keterangan'] = trim($value);
    }

}
