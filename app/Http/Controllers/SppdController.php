<?php

namespace App\Http\Controllers;

use App\Models\LaporanSppd;
use App\Models\Petugas;
use App\Models\Sppd;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SppdController extends Controller
{
    //

    public function generateSppd(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'surat_pernyataan_id' => 'required|exists:surat_pernyataan,id',
                'kegiatan_id' => 'required|exists:kegiatans,id',
                'tgl_berangkat' => 'required|date',
                'tgl_pulang' => 'required|date|after_or_equal:tgl_berangkat',
                'tujuan_kecamatan' => 'required|string|max:255',
                'tujuan_desa' => 'required|string|max:255',
                'petugas' => 'required'
            ]);


            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $existingSppd = Sppd::where('surat_pernyataan_id', $request->surat_pernyataan_id)->first();

            if ($existingSppd) {
                $sppd = $existingSppd;
                $sppd->update([
                    'start_date' => $request->tgl_berangkat,
                    'end_date' => $request->tgl_pulang,
                    'kegiatan_id' => $request->kegiatan_id,
                    'tujuan_kecamatan' => $request->tujuan_kecamatan,
                    'tujuan_desa' => $request->tujuan_desa,
                ]);
            } else {
                $sppd = Sppd::create([
                    'surat_pernyataan_id' => $request->surat_pernyataan_id,
                    'start_date' => $request->tgl_berangkat,
                    'end_date' => $request->tgl_pulang,
                    'kegiatan_id' => $request->kegiatan_id,
                    'tujuan_kecamatan' => $request->tujuan_kecamatan,
                    'tujuan_desa' => $request->tujuan_desa,
                ]);
            }


            foreach ($request->input('petugas') as $key => $value) {
                Petugas::create(
                    [
                        'name' => $value['nama'],
                        'jabatan' => $value['jabatan'],
                        'sppd_id' => $sppd->id
                    ]
                );
            }
            $startDate = new \DateTime($request->tgl_berangkat);
            $endDate = new \DateTime($request->tgl_pulang);
            $interval = $startDate->diff($endDate);
            $duration = $interval->days + 1;

            $laporanTemplates = [];
            for ($i = 0; $i < $duration; $i++) {
                $currentDate = clone $startDate;
                $currentDate->modify("+{$i} days");

                $laporanTemplates[] = [
                    'day' => $i + 1,
                    'tanggal' => $currentDate->format('Y-m-d'),
                    'formatted_date' => $currentDate->format('l, d F Y'),
                    'default_start_time' => '07:00',
                    'default_end_time' => '16:00',
                    'tips' => $this->getLaporanTips($i, $duration)
                ];
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'LAPORAN PERJALANAN DINAS berhasil dibuat/diperbarui',
                'data' => [
                    'sppd_id' => $sppd->id,
                    'duration' => $duration,
                    'laporan_templates' => $laporanTemplates,
                    'sppd' => $sppd->load(['kegiatan', 'suratPernyataan'])
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save laporan harian data
     */
    public function saveLaporanHarian(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sppd_id' => 'required|exists:sppd,id',
            'laporan' => 'required|array|min:1',
            'laporan.*.tanggal' => 'required|date',
            'laporan.*.activities' => 'required|array|min:1',
            'laporan.*.activities.*.keterangan' => 'required|string|min:10',
            'laporan.*.activities.*.start_time' => 'required|date_format:H:i',
            // pakai "after:start_time" supaya bandingannya di item activity yang sama
            'laporan.*.activities.*.end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $sppdId = $request->sppd_id;

            // Hapus semua laporan lama untuk SPPD ini
            LaporanSppd::where('sppd_id', $sppdId)->delete();

            $summary = []; // untuk ringkasannya di response

            foreach ($request->laporan as $hariIndex => $laporanHari) {
                $tanggal = $laporanHari['tanggal'];
                $activities = $laporanHari['activities'];

                // Hitung total menit per tanggal
                $totalMinutes = 0;
                foreach ($activities as $actIndex => $act) {
                    $start = Carbon::createFromFormat('H:i', $act['start_time']);
                    $end = Carbon::createFromFormat('H:i', $act['end_time']);
                    $totalMinutes += $start->diffInMinutes($end);
                }

                // Minimal 8 jam (480 menit) per hari
                if ($totalMinutes < 480) {
                    DB::rollBack();
                    $totalJam = floor($totalMinutes / 60);
                    $sisaMenit = $totalMinutes % 60;

                    return response()->json([
                        'success' => false,
                        'message' => "Durasi kegiatan minimal 8 jam per tanggal. Tanggal {$tanggal} baru {$totalJam} jam " . ($sisaMenit ? "{$sisaMenit} menit" : "")
                    ], 422);
                }

                // Simpan setiap activity sebagai baris terpisah
                foreach ($activities as $act) {
                    LaporanSppd::create([
                        'sppd_id' => $sppdId,
                        'tanggal' => $tanggal,
                        'keterangan' => $act['keterangan'],
                        'start_time' => $act['start_time'],
                        'end_time' => $act['end_time'],
                    ]);
                }

                $summary[] = [
                    'tanggal' => $tanggal,
                    'activities' => count($activities),
                    'total_minutes' => $totalMinutes,
                ];
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Laporan harian berhasil disimpan',
                'data' => [
                    'hari_count' => count($request->laporan),
                    'ringkasan' => $summary,
                ]
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tips for laporan based on day and total duration
     */
    private function getLaporanTips($dayIndex, $totalDays)
    {
        if ($dayIndex === 0) {
            return 'Tips Hari Pertama: Mulai dengan keberangkatan dari Mamasa, perjalanan ke kecamatan, melapor ke kantor camat (jika diperlukan), dan kegiatan pencacahan.';
        }

        if ($dayIndex === $totalDays - 1 && $totalDays > 1) {
            return 'Tips Hari Terakhir: Selesaikan kegiatan pencacahan/pengawasan dan perjalanan kembali ke Mamasa.';
        }

        if ($totalDays > 2 && $dayIndex > 0 && $dayIndex < $totalDays - 1) {
            return 'Tips Hari Tengah: Fokus pada kegiatan pencacahan/pengawasan di lokasi target.';
        }

        return null;
    }

}
