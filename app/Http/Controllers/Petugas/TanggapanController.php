<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Tanggapan;
use App\Exports\TanggapanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TanggapanController extends Controller
{
    // list tnggpan
    public function index()
    {
        $tanggapans = Tanggapan::with('petugas', 'pengaduan')->get();
        return view('petugas.tanggapan.index', compact('tanggapans'));
    }

    // untuk melihat tanggapan yang sudah di hapus
    public function trash()
    {
        $tanggapans = Tanggapan::onlyTrashed()->with('petugas', 'pengaduan')->get();
        return view('petugas.tanggapan.trash', compact('tanggapans'));
    }

    public function create()
    {
        return view('petugas.tanggapan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pengaduan' => 'required|exists:pengaduans,id',
            'tanggapan' => 'required|string',
        ]);

        $validated['id_petugas'] = auth()->id();
        $validated['tgl_tanggapan'] = now()->format('Y-m-d');

        Tanggapan::create($validated);
        return redirect('/petugas/tanggapan')->with('success', 'Tanggapan berhasil ditambah');
    }

    public function edit($id)
    {
        $tanggapan = Tanggapan::findOrFail($id);
        return view('petugas.tanggapan.edit', compact('tanggapan'));
    }

    public function update(Request $request, $id)
    {
        $tanggapan = Tanggapan::findOrFail($id);

        $validated = $request->validate([
            'tanggapan' => 'required|string',
        ]);

        $tanggapan->update($validated);
        return redirect('/petugas/tanggapan')->with('success', 'Tanggapan berhasil diubah');
    }

    // soft delete
    public function destroy($id)
    {
        $tanggapan = Tanggapan::findOrFail($id);
        $tanggapan->delete();
        return back()->with('success', 'Tanggapan berhasil dihapus');
    }

    // untuk memunculkan kembali data yang sudha dihapus menggunakan restore
    public function restore($id)
    {
        $tanggapan = Tanggapan::onlyTrashed()->findOrFail($id);
        $tanggapan->restore();
        return back()->with('success', 'Tanggapan berhasil dikembalikan');
    }

    // hapus permanen
    public function forceDelete($id)
    {
        $tanggapan = Tanggapan::onlyTrashed()->findOrFail($id);
        $tanggapan->forceDelete();
        return back()->with('success', 'Tanggapan berhasil dihapus permanen');
    }

    // export excel
    public function export($format)
    {
        $tanggapans = Tanggapan::with('petugas', 'pengaduan')->get();

        if ($format == 'excel') {
            return Excel::download(new TanggapanExport($tanggapans), 'tanggapan.xlsx');
        }

        return Excel::download(new TanggapanExport($tanggapans), 'tanggapan.csv');
    }

    public function exportPdf($tanggapanId)
    {
        // Hapus toArray() agar data tetap menjadi Eloquent Object
        $tanggapan = Tanggapan::where('id', $tanggapanId)->with(['pengaduan', 'petugas'])->firstOrFail();

        // Data dikirim sebagai Object ke Blade, pastikan Blade menggunakan sintaks ->
        view()->share('tanggapan', $tanggapan);

        // Menggunakan compact() lebih sederhana daripada view()->share()
        $pdf = Pdf::loadView('petugas.tanggapan.pdf', compact('tanggapan'));

        // Unduh pdf. Karena $tanggapan sekarang Object, akses ID-nya menggunakan ->
        $fileName = 'TANGGAPAN' . $tanggapan->id . '.pdf';
        return $pdf->download($fileName);
    }
}
