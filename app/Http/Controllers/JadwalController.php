<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Gallery;
use App\Models\Jadwal;
use App\Models\Penimbangan;
use Illuminate\Http\Request;
use App\Models\Keuangan;
use Carbon\Carbon as CarbonCarbon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jadwal = Jadwal::orderBy('tanggal_kegiatan','ASC')->get();
        $timbangan = Penimbangan::with('balita')->orderBy('tanggal_timbang','ASC')->paginate(100);
        $balita = Balita::all();
        $countBalita = count($balita);
        $chart = [];
        $tinggiBadan = [];
        $beratBadan = [];
        foreach($timbangan as $mp){
            $chart[]= $mp->balita->nama_balita;
            $beratBadan[]= $mp->bb;
            $tinggiBadan[]= $mp->tb;
        }

        $jenisKelaminLaki = Balita::where('jenis_kelamin','Laki-laki')->get();
        $laki[] = count($jenisKelaminLaki);

        $jenisKelaminPerem = Balita::where('jenis_kelamin','Perempuan')->get();
        $perem[] = count($jenisKelaminPerem);

        $gallery = Gallery::all();

        return view('welcome',compact('jadwal',
            'countBalita',
            'timbangan',
            'chart',
            'tinggiBadan',
            'beratBadan',
            'gallery',
            'balita',
            'laki',
            'perem',
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    // Validasi input form
    $request->validate([
        'tanggal_kegiatan' => 'required|date',
        'nama_kegiatan' => 'required|string',
        'waktu' => 'required|string'
    ]);

    // Simpan data ke database
    \App\Models\Jadwal::create([
        'user_id' => Auth::id(), // atau manual isi '1' kalau belum ada login
        'nama_kegiatan' => $request->nama_kegiatan,
        'tanggal_kegiatan' => $request->tanggal_kegiatan,
        'waktu' => $request->waktu
    ]);

    return redirect()->back()->with('success', 'Jadwal berhasil ditambahkan.');
}
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}