<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Sppd extends Model
{
    use HasFactory;

    protected $table = 'sppd';

    protected $fillable = [
        'surat_pernyataan_id',
        'start_date',
        'end_date',
        'kegiatan_id',
        'tujuan_kecamatan',
        'tujuan_desa',
        'sppd_path'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    // Relationships
    public function suratPernyataan()
    {
        return $this->belongsTo(SuratPernyataan::class, 'surat_pernyataan_id');
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function laporanSppd()
    {
        return $this->hasMany(LaporanSppd::class, 'sppd_id');
    }

    public function hasilTemuan()
    {
        return $this->hasMany(HasilTemuan::class, "sppd_id");
    }

    public function petugas()
    {
        return $this->hasMany(Petugas::class, "sppd_id");
    }


    public function documentations()
    {
        return $this->hasMany(Documentation::class, 'sppd_id');
    }

    // Accessors
    public function getDurationAttribute()
    {
        return Carbon::parse($this->start_date)->diffInDays(Carbon::parse($this->end_date)) + 1;
    }

    public function getFormattedStartDateAttribute()
    {
        return Carbon::parse($this->start_date)->format('d F Y');
    }

    public function getFormattedEndDateAttribute()
    {
        return Carbon::parse($this->end_date)->format('d F Y');
    }

    public function getTujuanLengkapAttribute()
    {
        return $this->tujuan_kecamatan . ', ' . $this->tujuan_desa;
    }

}
