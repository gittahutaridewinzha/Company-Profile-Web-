<?php

namespace App\Http\Controllers;

use App\Models\FileRevisi;
use App\Models\Project;
use App\Models\Revisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class RevisiProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($project_id)
    {
        // Cari data project berdasarkan ID
        $project = Project::findOrFail($project_id);

        // Ambil semua revisi yang berkaitan dengan project ini
        $revisis = Revisi::where('project_id', $project_id)->with('fileRevisi')->get();


        // Tampilkan ke view 'revisi.index'
        return view('back-end.pages.project.revisi-detail', compact('project', 'revisis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $project = Project::findOrFail($request->project_id);
        return view('back-end.pages.project.revisi', compact('project'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string', // mengganti 'keterangan' menjadi 'deskripsi'
            'status' => 'required|string',
        ]);

        Revisi::create([
            'project_id' => $request->project_id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'], // mengganti 'keterangan' menjadi 'deskripsi'
            'status' => $validated['status'],
        ]);

        return redirect()->route('projects.index')->with('success', 'Revisi berhasil ditambahkan');
    }

    public function uploadFile(Request $request, $revisi_id)
    {
        $request->validate([
            'file_revisi' => 'required|mimes:pdf,jpg,png|max:2048',
        ]);

        if ($request->hasFile('file_revisi')) {
            $file = $request->file('file_revisi');
            $filename = time() . '_' . $file->getClientOriginalName();

            $destinationPath = public_path('assets/revisi'); // Folder untuk menyimpan file

            // Pastikan foldernya ada
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // Pindahkan file ke folder yang sesuai
            $file->move($destinationPath, $filename);

            // Simpan informasi file ke dalam database (tabel file_revisi)
            FileRevisi::create([
                'revisi_id' => $revisi_id,
                'file' => $filename,
            ]);

            return redirect()->back()->with('success', 'File revisi berhasil diupload.');
        }

        return redirect()->back()->with('error', 'Gagal upload file.');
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
