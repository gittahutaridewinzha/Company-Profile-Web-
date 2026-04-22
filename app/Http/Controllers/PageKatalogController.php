<?php

namespace App\Http\Controllers;

use App\Models\FileKatalog;
use App\Models\JenisHunian;
use App\Models\Katalog;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class PageKatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil semua data jenis hunian & ruangan untuk ditampilkan sebagai filter
        $jenisHunianList = JenisHunian::all();
        $ruanganList = Ruangan::all();

        // Mulai query
        $katalogQuery = Katalog::query();

        // Filter berdasarkan ruangan
        if ($request->filled('ruangan_id')) {
            $katalogQuery->where('ruangan_id', $request->ruangan_id);
        }

        // Filter berdasarkan jenis hunian
        if ($request->filled('jenis_hunian_id')) {
            $katalogQuery->where('jenis_hunian_id', $request->jenis_hunian_id);
        }

        // Jika butuh search, bisa tambahkan ini juga
        if ($request->filled('search')) {
            $katalogQuery->where('judul', 'like', '%' . $request->search . '%');
        }

        // Ambil hasilnya
        $katalog = $katalogQuery->get();

        return view('front-end.pages.katalog', compact('katalog', 'jenisHunianList', 'ruanganList'));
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
    public function show($slug)
    {
        // Ambil data katalog berdasarkan slug
        $katalog = Katalog::with('kategorikatalog', 'jenishunian')->where('slug', $slug)->firstOrFail();

        // Gunakan ID dari $katalog untuk mencari FileKatalog
        $fileKatalogList = FileKatalog::where('katalog_id', $katalog->id)->get();

        // Ambil file katalog utama (gambar pertama misalnya)
        $fileKatalogUtama = $fileKatalogList->first();

        return view('front-end.pages.detail-katalog', compact('katalog', 'fileKatalogList', 'fileKatalogUtama'));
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
