<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{
    // Tampilkan halaman upload dengan data gambar
    public function upload()
    {
        $gambar = Gallery::latest()->get();
        return view('gallery.upload', ['gambar' => $gambar]);
    }

    // Proses simpan gambar ke folder public/data_file dan DB
    public function proses_upload(Request $request)
{
    $request->validate([
        'file' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'keterangan' => 'required|string|max:255',
    ]);

    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $nama_file = time() . '_' . $file->getClientOriginalName();
        $tujuan_upload = public_path('data_file');

        if (!file_exists($tujuan_upload)) {
            mkdir($tujuan_upload, 0777, true);
        }

        $file->move($tujuan_upload, $nama_file);

        Gallery::create([
            'image' => $nama_file,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Gambar berhasil diupload!');
    } else {
        return redirect()->back()->with('error', 'File tidak valid');
    }
}


    // Hapus gambar
    public function hapus($id)
{
    $gambar = Gallery::findOrFail($id);
    $file_path = public_path('data_file/' . $gambar->image);

    // Hanya hapus file jika nama file ada dan file-nya benar-benar ada
    if (!empty($gambar->image) && file_exists($file_path) && is_file($file_path)) {
        unlink($file_path);
    }

    $gambar->delete();

    return redirect()->back()->with('success', 'Gambar berhasil dihapus!');
}


    // Tampilkan galeri di halaman utama (welcome.blade.php)
    public function showWelcome()
    {
        $gambar = Gallery::latest()->get();
        return view('welcome', ['gambar' => $gambar]);
    }
}