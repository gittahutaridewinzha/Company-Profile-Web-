<?php

namespace App\Http\Controllers;

use App\Models\FileKatalog;
use App\Models\JenisHunian;
use App\Models\Katalog;
use App\Models\KategoriKatalog;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class KatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $katalog = Katalog::all();
        return view('back-end.pages.katalog.index', compact('katalog'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenishunian = JenisHunian::all();
        $kategorikatalog = KategoriKatalog::all();
        $ruangan= Ruangan::all();
        return view('back-end.pages.katalog.create', compact('kategorikatalog', 'jenishunian', 'ruangan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string',
            'jenis_hunian_id' => 'required|exists:jenis_hunian,id',
            'ruangan_id'=> 'required|exists:ruangan,id',
            'kategori_katalog_id' => 'required|exists:kategori_katalog,id',
            'deskripsi' => 'required|string',
            'harga' => 'required|string',
        ]);

        Katalog::create([
            'judul' => $request->judul,
            'jenis_hunian_id' => $request->jenis_hunian_id,
            'ruangan_id'=>$request->ruangan_id,
            'kategori_katalog_id' => $request->kategori_katalog_id,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
        ]);

        return redirect()->route('katalog.index')->with('success', 'data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $katalog = Katalog::with(['jenishunian', 'kategorikatalog'])->findOrFail($id);
        return view('back-end.pages.katalog.detail', compact('katalog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $katalog = Katalog::findOrFail($id);
        $jenishunian = JenisHunian::all();
        $kategori = KategoriKatalog::all();
        $ruangan = Ruangan::all();

        return view('back-end.pages.katalog.edit', compact('katalog', 'jenishunian', 'kategori', 'ruangan'));
    }

    public function update(Request $request, $id)
    {
        Log::info('--- [KATALOG UPDATE START] ---');

        $request->validate([
            'judul' => 'required|string|max:255',
            'jenis_hunian_id' => 'required|exists:jenis_hunian,id',
            'ruangan_id'=>'required|exists:ruangan,id',
            'kategori_katalog_id' => 'required|exists:kategori_katalog,id',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
        ]);

        Log::info('Request data diterima', $request->all());

        $katalog = Katalog::findOrFail($id);
        Log::info('Data katalog sebelum update', $katalog->toArray());

        // Update data
        $katalog->judul = $request->judul;
        $katalog->jenis_hunian_id = $request->jenis_hunian_id;
        $katalog->ruangan_id = $request->ruangan_id;
        $katalog->kategori_katalog_id = $request->kategori_katalog_id;
        $katalog->deskripsi = $request->deskripsi;
        $katalog->harga = $request->harga;
        $katalog->save();

        Log::info('Data katalog setelah update', $katalog->toArray());

        // Hapus gambar
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $fileId) {
                $file = FileKatalog::find($fileId);
                if ($file) {
                    try {
                        $oldPath = public_path('images/katalog/' . $file->gambar);
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                        $file->delete();

                        Log::info('Gambar berhasil dihapus', [
                            'file_id' => $fileId,
                            'gambar' => $file->gambar,
                        ]);
                    } catch (\Exception $e) {
                        Log::error('Gagal menghapus gambar', [
                            'file_id' => $fileId,
                            'error' => $e->getMessage(),
                        ]);
                    }
                } else {
                    Log::warning('File untuk dihapus tidak ditemukan', ['file_id' => $fileId]);
                }
            }
        }

        // Ganti gambar
        // Ganti gambar
        if ($request->hasFile('edit_images')) {
            foreach ($request->file('edit_images') as $fileId => $image) {
                $file = FileKatalog::find($fileId);
                if ($file && $image) {
                    try {
                        // Hapus gambar lama di public/asset/katalog
                        $oldPath = public_path('images/katalog/' . $file->gambar);
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }

                        // Simpan gambar baru ke public/asset/katalog
                        $filename = uniqid() . '.' . $image->getClientOriginalExtension();
                        $image->move(public_path('images/katalog'), $filename);

                        // Simpan ke database
                        $file->gambar = $filename;
                        $file->save();

                        Log::info('Gambar berhasil diganti', [
                            'file_id' => $fileId,
                            'new_filename' => $filename,
                        ]);
                    } catch (\Exception $e) {
                        Log::error('Gagal mengganti gambar', [
                            'file_id' => $fileId,
                            'error' => $e->getMessage(),
                        ]);
                    }
                } else {
                    Log::warning('File untuk diganti tidak ditemukan atau tidak ada file upload', ['file_id' => $fileId]);
                }
            }
        }

        Log::info('--- [KATALOG UPDATE END] ---');

        return redirect()->route('katalog.index')->with('success', 'Katalog berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $katalog = Katalog::FindorFail($id);
        $katalog->delete();
        return redirect()->back()->with('success', 'data berhasil dihapus');
    }
}
