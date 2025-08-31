<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    //

    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $kegiatans = Kegiatan::when($q, function ($query) use ($q) {
            $query->where(function ($s) use ($q) {
                $s->where('name', 'like', "%{$q}%");
            });
        })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('kegiatans.index', compact('kegiatans', 'q'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        try {
            Kegiatan::create($validated);
            return redirect()->route('kegiatans.index')->with('success', 'Kegiatan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->route('kegiatans.index')->with('error', 'Gagal menambahkan kegiatan: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        try {
            $kegiatan->update($validated);
            return redirect()->route('kegiatans.index')->with('success', 'Kegiatan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('kegiatans.index')->with('error', 'Gagal memperbarui kegiatan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kegiatan $kegiatan)
    {
        try {
            $kegiatan->delete();
            return redirect()->route('kegiatans.index')->with('success', 'Kegiatan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('kegiatans.index')->with('error', 'Gagal menghapus kegiatan: ' . $e->getMessage());
        }
    }
}
