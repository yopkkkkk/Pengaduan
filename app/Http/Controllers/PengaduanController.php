<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class PengaduanController extends Controller
{
    public function store(Request $request)
    {
        Pengaduan::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
            'tempat' => $request->tempat,
            'instansi' => $request->instansi,
            'kategori' => $request->kategori,
            'status' => 'proses'
        ]);

        return redirect('/dashboard-masyarakat');
    }

    public function dashboard()
    {
        $pengaduans = Pengaduan::latest()->get();

        return view('dashboard_masyarakat', compact('pengaduans'));
    }

    public function admin()
    {
        $pengaduans = Pengaduan::latest()->get();

        $total = Pengaduan::count();
        $proses = Pengaduan::where('status', 'proses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();

        return view('dashboard', compact(
            'pengaduans',
            'total',
            'proses',
            'selesai'
        ));
    }
}