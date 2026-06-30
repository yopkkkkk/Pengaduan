<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class AdminController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::latest()->get();

        $total = Pengaduan::count();

        $proses = Pengaduan::where('status', 'proses')->count();

        $selesai = Pengaduan::where('status', 'selesai')->count();

        return view('admin.dashboard', compact(
            'pengaduans',
            'total',
            'proses',
            'selesai'
        ));
    }
    public function selesai($id)
    {
        $pengaduan = Pengaduan::find($id);

        $pengaduan->status = 'selesai';

        $pengaduan->save();

        return redirect('/admin');
    }

    public function hapus($id)
    {
        $pengaduan = Pengaduan::find($id);

        $pengaduan->delete();

        return redirect('/admin');
    }
}