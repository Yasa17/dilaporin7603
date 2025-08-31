<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanSppd extends Model
{
    use HasFactory;

    protected $table = 'laporan_sppd';

    protected $fillable = [
        'sppd_id',
        'tanggal',
        'keterangan',
        'start_time',
        'end_time'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i'
    ];

    // Relationships
    public function sppd()
    {
        return $this->belongsTo(Sppd::class, 'sppd_id');
    }

    // Accessors
    public function getFormattedTanggalAttribute()
    {
        return Carbon::parse($this->tanggal)->format('l, d F Y');
    }

    public function getDurationHoursAttribute()
    {
        $start = Carbon::createFromFormat('H:i', $this->start_time);
        $end = Carbon::createFromFormat('H:i', $this->end_time);

        return $start->diffInMinutes($end) / 60;
    }

    public function getFormattedDurationAttribute()
    {
        $hours = $this->duration_hours;
        $wholeHours = floor($hours);
        $minutes = ($hours - $wholeHours) * 60;

        if ($minutes > 0) {
            return $wholeHours . ' jam ' . round($minutes) . ' menit';
        }

        return $wholeHours . ' jam';
    }

    // Scopes
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('tanggal', $date);
    }

    public function scopeOrderByDate($query)
    {
        return $query->orderBy('tanggal');
    }
}
