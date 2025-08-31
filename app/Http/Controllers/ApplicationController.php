<?php

namespace App\Http\Controllers;

use App\Mail\TravelReportMail;
use App\Models\Documentation;
use App\Models\HasilTemuan;
use App\Models\Kegiatan;
use App\Models\Sppd;
use App\Models\SuratPernyataan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon as SupportCarbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpWord\TemplateProcessor;

use function PHPUnit\Framework\countOf;

class ApplicationController extends Controller
{
    //

    public function sendEmail(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:surat_pernyataan,id',
            'recipients' => 'required|array',
            'recipients.*' => 'exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'nullable|string'
        ]);

        try {
            // Ambil data surat pernyataan dengan relasi
            $application = SuratPernyataan::with('user', 'sppd', 'sppd.kegiatan')->findOrFail($request->application_id);

            // Ambil data penerima email
            $recipients = User::whereIn('id', $request->recipients)->get();

            // Data untuk email
            $emailData = [
                'application' => $application,
                'subject' => $request->subject,
                'customMessage' => $request->message,
                'senderName' => auth()->user()->name
            ];

            // Kirim email ke setiap penerima
            foreach ($recipients as $recipient) {
                Mail::to($recipient->email)->send(new TravelReportMail($emailData));
            }

            return redirect()->back()->with('success', 'Email berhasil dikirim ke ' . $recipients->count() . ' penerima.');

        } catch (\Exception $e) {
            dd($e);
            return redirect()->back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $sp = SuratPernyataan::findOrFail($id);
        if ($sp) {
            $sp->delete();
        } else {
            return redirect()->back()->with('error', 'gagal menghapus data sppd tidak ditemukan');
        }
        return redirect()->back()->with('success', 'Berhasil menghapus data sppd');

    }

    public function downloadSppd($id)
    {
        $sppd = Sppd::with('suratPernyataan.user')->findOrFail($id);

        // Security check - hanya user yang membuat SPPD yang bisa download
        if ($sppd->suratPernyataan->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengunduh file ini.'
            ], 403);
        }

        if (!$sppd->sppd_path) {
            return response()->json([
                'success' => false,
                'message' => 'File LAPORAN PERJALANAN DINAS belum tersedia.'
            ], 404);
        }

        $filePath = storage_path('app/public/' . $sppd->sppd_path);

        if (!file_exists($filePath)) {
            return response()->json([
                'success' => false,
                'message' => 'File LAPORAN PERJALANAN DINAS tidak ditemukan di server.'
            ], 404);
        }

        // Generate friendly filename
        $userName = str_replace(' ', '_', $sppd->suratPernyataan->user->name);
        $date = date('Y-m-d', strtotime($sppd->start_date));
        $fileName = "LAPORAN PERJALANAN DINAS_{$userName}_{$date}.docx";

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sppd_id' => 'required|exists:sppd,id',
            'dokumentasi' => 'required|array|min:2',
            'dokumentasi.*' => 'image|mimes:jpg,jpeg,png|max:3072',
        ]);


        $sppd = Sppd::with([
            'suratPernyataan.user',
            'kegiatan',
            'laporanSppd',
            'hasilTemuan',
            'documentations',
            'petugas'
        ])->find($validated['sppd_id']);

        if (!$sppd) {
            return response()->json([
                'success' => false,
                'message' => 'Data LAPORAN PERJALANAN DINAS tidak ditemukan.',
            ], 404);
        }

        if ($request->hasFile('dokumentasi')) {
            foreach ($request->file('dokumentasi') as $file) {
                if (!$file->isValid())
                    continue;

                $path = $file->store('sppd/dokumentasi', 'public');
                Documentation::create([
                    'sppd_id' => $sppd->id,
                    'image' => $path,
                ]);
            }

            $sppd->load('documentations');
        }

        $templatePath = public_path('templates/template_sppd.docx');
        if (!file_exists($templatePath)) {
            return response()->json([
                'success' => false,
                'message' => 'Template surat LAPORAN PERJALANAN DINAS tidak ditemukan. Letakkan di public/templates/template_sppd.docx',
            ], 404);
        }

        // Siapkan nilai yang aman dari null
        $pemohon = $sppd->suratPernyataan?->user;
        $nama = $pemohon?->name ?? '-';
        $jabatan = $pemohon?->jabatan ?? '-';
        $nip = $pemohon?->nip ?? 'user';
        $kegiatan = $sppd->kegiatan?->name ?? '-';
        $desa = $sppd->tujuan_desa ?? '-';
        $kec = $sppd->tujuan_kecamatan ?? '-';

        $startDate = Carbon::parse($sppd->start_date);
        $endDate = Carbon::parse($sppd->end_date);

        // Jumlah hari inklusif
        $jumlahHari = $startDate->diffInDays($endDate) + 1;

        $perihal = "Perjalanan dinas dalam rangka {$kegiatan} selama {$jumlahHari} hari di desa {$desa} kecamatan {$kec}";

        $tp = new TemplateProcessor($templatePath);

        // Set value sesuai placeholder di DOCX (sesuaikan kalau berbeda)
        $tp->setValue('name', $nama);
        $tp->setValue('jabatan', $jabatan);
        $tp->setValue('start_date', $startDate->translatedFormat('d F Y'));
        $tp->setValue('end_date', $endDate->translatedFormat('d F Y'));
        $tp->setValue('perihal', $perihal);

        // Hasil temuan (gunakan koleksi dari eager load)
        $temuanList = $sppd->hasilTemuan ?? collect();
        $countTemuan = $temuanList->count();

        $petugasList = $sppd->petugas ?? collect();
        $countPetugas = $petugasList->count();


        $laporan = $sppd->laporanSppd
            ->sortBy(['tanggal', 'start_time'])        // urutkan biar rapi
            ->groupBy(function ($row) {                 // group per tanggal
                return Carbon::parse($row->tanggal)->toDateString();
            });

        $hariCount = $laporan->count();

        if ($hariCount > 0) {
            // Clone outer: satu block per tanggal
            $tp->cloneBlock('laporan_block', $hariCount, true, true);

            // Kita butuh referensi untuk hitung "Hari ke-"
            $mulai = Carbon::parse($sppd->start_date)->startOfDay();

            $dayIdx = 0;
            foreach ($laporan as $tanggal => $activities) {
                $dayIdx++;

                // Set "Hari ke-" berdasarkan selisih dari start_date (inklusif)
                $hariKe = $mulai->diffInDays(Carbon::parse($tanggal)->startOfDay()) + 1;

                // Isi placeholder di outer block ke-dayIdx
                $tp->setValue("hari#{$dayIdx}", $hariKe);
                $tp->setValue("tanggal#{$dayIdx}", Carbon::parse($tanggal)->translatedFormat('d F Y'));

                // Clone inner block (data_block) di dalam outer ke-dayIdx
                $actCount = $activities->count();
                $tp->cloneBlock("data_block#{$dayIdx}", $actCount, true, true);

                // Isi setiap activity di tanggal tsb
                $innerIdx = 0;
                foreach ($activities as $act) {
                    $innerIdx++;

                    $start = Carbon::parse($act->start_time)->format('H:i');
                    $end = Carbon::parse($act->end_time)->format('H:i');

                    $tp->setValue("start_time#{$dayIdx}#{$innerIdx}", $start);
                    $tp->setValue("end_time#{$dayIdx}#{$innerIdx}", $end);
                    $tp->setValue("keterangan#{$dayIdx}#{$innerIdx}", $act->keterangan ?? '-');
                }
            }
        } else {
            $tp->cloneBlock('laporan_block', 0, true, true);
        }


        if ($countPetugas > 0) {
            $tp->cloneBlock('petugas_block', $countPetugas, true, true);
            foreach ($petugasList as $i => $petugas) {
                $idx = $i + 1;
                $tp->setValue("nama#{$idx}", $petugas->name ?? '-');
                $tp->setValue("jabatan_user#{$idx}", $petugas->jabatan ?? '-');
            }
        } else {
            $tp->cloneBlock('petugas_block', 0);
        }

        if ($countTemuan > 0) {
            $tp->cloneBlock('temuan_block', $countTemuan, true, true);
            foreach ($temuanList as $i => $temuan) {
                $idx = $i + 1;
                $tp->setValue("keterangan#{$idx}", $temuan->keterangan ?? '-');
                $tp->setValue("solusi#{$idx}", $temuan->solusi ?? '-');
            }
        } else {
            // Hilangkan blok bila tidak ada temuan
            $tp->cloneBlock('temuan_block', 0);
        }


        $docs = $sppd->documentations ?? collect();
        $docsCount = $docs->count();


        if ($docsCount > 0) {
            $tp->cloneBlock('dokumentasi_block', $docsCount, true, true);
            $i = 0;
            foreach ($docs as $doc) {
                $i++;

                $absPath = Storage::disk('public')->path($doc->image);

                $caption = pathinfo($doc->image, PATHINFO_BASENAME);

                $tp->setValue("idx#{$i}", $i);
                $tp->setValue("caption#{$i}", $caption);

                $tp->setImageValue("foto#{$i}", [
                    'path' => $absPath,
                    'width' => 450,
                    'height' => 280,
                ]);
            }
        } else {
            // Hilangkan blok jika tidak ada dokumentasi
            $tp->cloneBlock('dokumentasi_block', 0, true, true);
        }

        // Simpan file ke storage/app/public/sppd
        $dir = 'sppd';
        $fileName = "sppd{$nip}_" . time() . ".docx";

        // Pastikan folder ada
        if (!Storage::disk('public')->exists($dir)) {
            Storage::disk('public')->makeDirectory($dir);
        }

        $outputPath = Storage::disk('public')->path("{$dir}/{$fileName}");
        $tp->saveAs($outputPath);

        // Simpan path relatif ke kolom sppd_path
        $storePath = "{$dir}/{$fileName}";
        $sppd->update(['sppd_path' => $storePath]);

        return response()->json([
            'success' => true,
            'message' => 'LAPORAN PERJALANAN DINAS berhasil digenerate.',
            'sppd_id' => $sppd->id,
            'download_url' => route('sppd.download', $sppd->id),
            'file_name' => $fileName,
        ]);
    }


    public function index()
    {
        $user = Auth::user();

        $query = SuratPernyataan::query();

        if ($user->role != 'admin') {
            $query->where('user_id', $user->id);
        }

        $paginated = $query->with(['user', 'sppd.kegiatan'])->paginate(10);
        $users = User::select('id', 'name', 'email')->orderBy('name')->get();


        return view("applications.index", compact('paginated', 'users'));
    }

    public function create()
    {
        $kegiatans = Kegiatan::where('end_date', '>=', Carbon::now()->subDays(5))->get();
        return view('applications.create', compact('kegiatans'));
    }


    public function generateSp(Request $request)
    {
        try {

            $validated['unit_kerja'] = 'BPS Kabupaten Mamasa';

            $user = auth()->user();

            $templatePath = public_path('templates/surat_pernyataan_template.docx');
            if (!file_exists($templatePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Template surat pernyataan tidak ditemukan. Pastikan file template ada di public/templates/'
                ], 404);
            }

            $templateProcessor = new TemplateProcessor($templatePath);

            $tanggalSurat = Carbon::parse($request->input('tanggal_surat'))->locale('id');
            $formattedDate = $tanggalSurat->translatedFormat('d F Y');

            $templateProcessor->setValue('name', $user->name);
            $templateProcessor->setValue('nip', $user->nip);
            $templateProcessor->setValue('pangkat', $user->pangkat ?? '-');
            $templateProcessor->setValue('golongan', $user->golongan ?? '-');
            $templateProcessor->setValue('jabatan', $user->jabatan ?? '-');
            $templateProcessor->setValue('unit_kerja', $validated['unit_kerja']);
            $templateProcessor->setValue('created_at', $formattedDate);

            $fileName = 'surat_pernyataan_' . ($user->nip ?? 'user') . '_' . time() . '.docx';
            $storeDir = 'surat_pernyataan';
            $storePath = $storeDir . '/' . $fileName;
            $outputPath = storage_path('app/public/' . $storePath);

            if (!is_dir(dirname($outputPath))) {
                mkdir(dirname($outputPath), 0755, true);
            }

            $templateProcessor->saveAs($outputPath);

            $suratPernyataan = SuratPernyataan::create([
                'user_id' => $user->id,
                'unit_kerja' => $validated['unit_kerja'],
                'sp_path' => $storePath,
                'created_at' => $tanggalSurat
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Surat pernyataan berhasil di-generate',
                'surat_id' => $suratPernyataan->id,
                'download_url' => route('surat-pernyataan.download', $suratPernyataan->id),
                'file_name' => $fileName,
                'payload' => [
                    'name' => $user->name,
                    'nip' => $user->nip,
                    'jabatan' => $user->jabatan,
                    'unit_kerja' => $validated['unit_kerja'],
                    'tanggal_surat' => $formattedDate,
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadSp($id)
    {
        $sp = SuratPernyataan::findOrFail($id);

        $absPath = storage_path('app/public/' . $sp->sp_path);
        if (!file_exists($absPath)) {
            abort(404, 'File tidak ditemukan');
        }
        return response()->download($absPath);
    }

    public function download($id)
    {
        try {
            $suratPernyataan = SuratPernyataan::findOrFail($id);

            if ($suratPernyataan->user_id !== auth()->user()->id) {
                abort(403, 'Unauthorized access');
            }

            $filePath = storage_path('app/public/' . $suratPernyataan->file_path);

            if (!file_exists($filePath)) {
                abort(404, 'File tidak ditemukan');
            }

            $fileName = 'Surat_Pernyataan_' . $suratPernyataan->nama . '_' . $suratPernyataan->nip . '.docx';

            return response()->download($filePath, $fileName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ]);

        } catch (\Exception $e) {
            abort(500, 'Terjadi kesalahan saat mengunduh file');
        }
    }

    public function view($id)
    {
        try {
            $suratPernyataan = SuratPernyataan::findOrFail($id);

            // Check permission
            if ($suratPernyataan->user_id !== auth()->id()) {
                abort(403, 'Unauthorized access');
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $suratPernyataan->id,
                    'nama' => $suratPernyataan->nama,
                    'nip' => $suratPernyataan->nip,
                    'jabatan' => $suratPernyataan->jabatan,
                    'unit_kerja' => $suratPernyataan->unit_kerja,
                    'tanggal_surat' => $suratPernyataan->tanggal_surat,
                    'keterangan' => $suratPernyataan->keterangan,
                    'created_at' => $suratPernyataan->created_at->format('d M Y H:i')
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }


    /**
     * Alternative method using Eloquent Model (jika ada Model HasilTemuan)
     */
    public function saveHasilTemuanEloquent(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'sppd_id' => 'required|integer|exists:sppd,id',
                'temuan' => 'required|array|min:3',
                'temuan.*.keterangan' => 'required|string|min:50',
                'temuan.*.solusi' => 'required|string|min:30'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak valid.',
                    'errors' => $validator->errors()
                ], 422);
            }

            $sppdId = $request->sppd_id;
            $temuanData = $request->temuan;

            DB::beginTransaction();

            try {
                // Hapus data temuan lama jika ada
                HasilTemuan::where('sppd_id', $sppdId)->delete();

                // Insert data temuan baru
                foreach ($temuanData as $temuan) {
                    HasilTemuan::create([
                        'sppd_id' => $sppdId,
                        'keterangan' => trim($temuan['keterangan']),
                        'solusi' => trim($temuan['solusi'])
                    ]);
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Hasil temuan berhasil disimpan.',
                    'data' => [
                        'sppd_id' => $sppdId,
                        'total_temuan' => count($temuanData)
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }


}
