<?php

namespace App\Http\Controllers;

use App\Models\FileReferensi;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil project berdasarkan customer yang login
        $project = Project::with(['ruangans', 'revisis', 'revisiTerakhir', 'chats', 'dokumen', 'jenishunian', 'provinsi', 'kota', 'timeline'])
            ->where('customer_id', Auth::guard('customer')->id())
            ->first();

        // Ambil revisis terkait dengan proyek yang dipilih
        $revisis = $project->revisis;

        // Kirim project dan revisis ke view
        return view('front-end.pages.client', compact('project', 'revisis'));
    }


    public function uploadReferensi(Request $request, $project_id)
{
    // Validasi file yang diupload
    $request->validate([
        'referensi' => 'required|mimes:pdf,jpg,png|max:2048',  // Ubah sesuai tipe file yang diinginkan
    ]);

    // Cek apakah ada file yang diupload
    if ($request->hasFile('referensi')) {
        $file = $request->file('referensi');
        $filename = time() . '_' . $file->getClientOriginalName();

        // Tentukan folder tujuan untuk menyimpan file
        $destinationPath = public_path('assets/referensi');

        // Pastikan folder tujuan ada
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        // Pindahkan file ke folder tujuan
        $file->move($destinationPath, $filename);

        // Simpan informasi file ke database
        FileReferensi::create([
            'project_id' => $project_id,
            'file' => $filename,
        ]);

        return back()->with('success', 'File referensi berhasil di-upload.');
    }

    return back()->with('error', 'Gagal upload file referensi.');
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
