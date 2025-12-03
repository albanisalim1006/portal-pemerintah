<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    /**
     * Menampilkan daftar pengaduan yang masih aktif
     */
    public function index()
    {
        $pengaduans = Pengaduan::where('status', 'active')
            ->with('tanggapans')
            ->get();

        return view('petugas.pengaduan.index', compact('pengaduans'));
    }

    /**
     * Menampilkan detail pengaduan (hanya jika statusnya aktif)
     */
    public function show($id)
    {
        $pengaduan = Pengaduan::where('id', $id)
            ->where('status', 'active') // cegah akses pengaduan non-active
            ->with('tanggapans.petugas')
            ->firstOrFail();

        return view('petugas.pengaduan.show', compact('pengaduan'));
    }

    /**
     * Menyimpan tanggapan petugas
     */
    public function tanggapanStore(Request $request, $id)
    {
        // Cek apakah pengaduan masih active
        $pengaduan = Pengaduan::where('id', $id)->where('status', 'active')->firstOrFail();
        
        // Validasi form
        $validated = $request->validate([
            'tanggapan' => 'required|string',
        ]);

        // Simpan tanggapan
        Tanggapan::create([
            'id_pengaduan' => $id,
            'id_petugas' => Auth::id(),
            'tanggapan' => $validated['tanggapan'],
            'tgl_tanggapan' => now()->format('Y-m-d'),
        ]);

        // Ubah status menjadi sudah ditanggapi
        $pengaduan->update([
            'status' => 'ditanggapi'
        ]);

        return back()->with('success', 'Tanggapan berhasil dikirim');
    }
}
