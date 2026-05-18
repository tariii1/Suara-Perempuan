<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;

class ReportController extends Controller
{
    // LIST / DASHBOARD
    public function index()
    {
        $laporans = Laporan::latest()->get();
        return view('report.index', compact('laporans'));
    }

    // STORE (CREATE)
    public function store(Request $request)
    {
        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'kategori'      => 'required|string|max:100',
            'urgensi'       => 'required|string|max:50',
            'deskripsi'     => 'required|string',
        ]);

        Laporan::create([
            'judul_laporan' => $request->judul_laporan,
            'kategori'      => $request->kategori,
            'urgensi'       => $request->urgensi,
            'deskripsi'     => $request->deskripsi,
            'status'        => 'Pending',
        ]);

        return redirect()->route('report.index')
            ->with('success', 'Laporan berhasil dibuat');
    }

    // EDIT (JSON untuk modal)
    public function edit($id)
    {
        $laporan = Laporan::findOrFail($id);
        return response()->json($laporan);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'kategori'      => 'required|string|max:100',
            'urgensi'       => 'required|string|max:50',
            'deskripsi'     => 'required|string',
        ]);

        $laporan = Laporan::findOrFail($id);

        $laporan->update([
            'judul_laporan' => $request->judul_laporan,
            'kategori'      => $request->kategori,
            'urgensi'       => $request->urgensi,
            'deskripsi'     => $request->deskripsi,
        ]);

        return redirect()->route('report.index')
            ->with('success', 'Laporan berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->delete();

        return redirect()->route('report.index')
            ->with('success', 'Laporan berhasil dihapus');
    }
    public function create()
{
    return view('report.create');
}
}