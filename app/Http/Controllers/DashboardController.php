<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();

        $lakiLaki = Siswa::where('jenis_kelamin', 'Laki-laki')->count();

        $perempuan = Siswa::where('jenis_kelamin', 'Perempuan')->count();

        $totalKelas = Siswa::distinct('kelas')->count('kelas');

        $siswaTerbaru = Siswa::latest('id')->take(8)->get();

        $siswaPerKelas = Siswa::query()
            ->select('kelas', DB::raw('COUNT(*) as total'))
            ->groupBy('kelas')
            ->orderBy('kelas')
            ->pluck('total', 'kelas');

        return view('dashboard', compact(
            'totalSiswa',
            'lakiLaki',
            'perempuan',
            'totalKelas',
            'siswaTerbaru',
            'siswaPerKelas'
        ));
    }
}
