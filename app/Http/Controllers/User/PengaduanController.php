<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::where('id_users', Auth::id())->get();
        return view('user.pengaduan.index', compact('pengaduans'));
    }

    public function create()
    {
        return view('user.pengaduan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'nik' => 'required|string',
            'isi_laporan' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $validated['id_users'] = Auth::id();
        $validated['tgl_pengaduan'] = now()->format('Y-m-d');

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('pengaduans', 'public');
        }

        Pengaduan::create($validated);
        return redirect('/user/pengaduan')->with('success', 'Pengaduan berhasil dibuat');
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('user.pengaduan.show', compact('pengaduan'));
    }

    public function nonActive($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        // Hanya boleh dinonaktifkan jika belum ditanggapi
        if ($pengaduan->tanggapans()->exists()) {
            return back()->with('error', 'Pengaduan sudah ditanggapi, tidak bisa dinonaktifkan.');
        }

        // Nonaktifkan permanen
        $pengaduan->status = 'nonactive';
        $pengaduan->save();

        return back()->with('success', 'Pengaduan berhasil dibatalkan.');
    }


}
