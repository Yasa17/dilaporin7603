<?php

namespace App\Http\Controllers;

use App\Mail\KegiatanReminderMail;
use App\Models\Kegiatan;
use App\Models\Sppd;
use App\Models\SuratPernyataan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DashboardController extends Controller
{
    //

    public function sendReminder(Request $request)
    {
        $validated = $request->validate([
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'users' => 'required|array|min:1',
            'users.*' => 'required|exists:users,id'
        ]);

        try {
            $kegiatan = Kegiatan::findOrFail($validated['kegiatan_id']);

            $emailsSent = 0;
            $emailsFailed = 0;
            $failedUsers = [];

            // Kirim email ke setiap user
            foreach ($validated['users'] as $userId) {
                try {
                    $user = User::findOrFail($userId);

                    // Kirim email
                    Mail::to($user->email)->send(new KegiatanReminderMail($user, $kegiatan));

                    $emailsSent++;



                } catch (\Exception $e) {
                    $emailsFailed++;
                    $failedUsers[] = $user->name ?? "User ID: $userId";
                }
            }

            if ($emailsFailed === 0) {
                return redirect()->back()->with('success', "Reminder berhasil dikirim ke $emailsSent user untuk kegiatan: {$kegiatan->name}");
            } else {
                return redirect()->back()->with('success', "Reminder dikirim ke $emailsSent user, namun $emailsFailed email gagal dikirim");
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function index()
    {
        $user = Auth::user();

        // Total Users (hanya admin yang bisa lihat)
        $totalUsers = $user->role == 'admin' ? User::count() : 0;
        $kegiatans = Kegiatan::whereDate('end_date', '>=', Carbon::now())->get();

        // Total Surat Pernyataan
        if ($user->role == 'admin') {
            $totalSuratPernyataan = SuratPernyataan::count();
            $totalSppd = Sppd::count();
        } else {
            $totalSuratPernyataan = SuratPernyataan::where('user_id', $user->id)->count();
            $totalSppd = Sppd::whereHas('suratPernyataan', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
        }

        // Total Kegiatan (semua user bisa lihat)
        $totalKegiatan = Kegiatan::count();

        // Data untuk chart (SPPD per bulan dalam tahun ini)
        $sppdPerMonth = [];
        if ($user->role == 'admin') {
            $sppdPerMonth = Sppd::select(
                DB::raw('MONTH(start_date) as month'),
                DB::raw('COUNT(*) as total')
            )
                ->whereYear('start_date', date('Y'))
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->pluck('total', 'month')
                ->toArray();
        } else {
            $sppdPerMonth = Sppd::select(
                DB::raw('MONTH(start_date) as month'),
                DB::raw('COUNT(*) as total')
            )
                ->whereHas('suratPernyataan', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->whereYear('start_date', date('Y'))
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->pluck('total', 'month')
                ->toArray();
        }

        // Format data untuk chart (pastikan ada data untuk semua bulan)
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $sppdPerMonth[$i] ?? 0;
        }

        // Recent SPPD
        $recentSppd = [];
        if ($user->role == 'admin') {
            $recentSppd = Sppd::with(['suratPernyataan.user', 'kegiatan'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } else {
            $recentSppd = Sppd::with(['suratPernyataan.user', 'kegiatan'])
                ->whereHas('suratPernyataan', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        }

        $users = User::where('role', 'user')->get();
        return view('welcome', compact(
            'totalUsers',
            'totalSuratPernyataan',
            'totalSppd',
            'totalKegiatan',
            'chartData',
            'recentSppd',
            'user',
            'kegiatans',
            'users'
        ));
    }
}
