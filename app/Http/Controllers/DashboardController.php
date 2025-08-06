<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Keuangan;
use App\Models\Jadwal;
use App\Models\Penimbangan; // <-- Ini dipindahkan ke tempat yang benar
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jumlahMasuk = Keuangan::sum('pemasukan');
        $jumlahKeluar = Keuangan::sum('pengeluaran');
        $saldo = $jumlahMasuk - $jumlahKeluar;
        $jumlahBalita = Balita::count();

        $jadwals = Jadwal::orderBy('tanggal_kegiatan', 'ASC')->get();

        return view('dashboard', compact(
            'jumlahBalita',
            'jumlahMasuk',
            'jumlahKeluar',
            'saldo',
            'jadwals'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
