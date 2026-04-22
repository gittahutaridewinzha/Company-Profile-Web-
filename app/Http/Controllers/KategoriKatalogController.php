<?php

namespace App\Http\Controllers;

use App\Models\KategoriKatalog;
use Illuminate\Http\Request;

class KategoriKatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategorikatalog = KategoriKatalog::all();
        return view('back-end.pages.kategori-katalog.index', compact('kategorikatalog'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back-end.pages.kategori-katalog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string',
        ]);

        KategoriKatalog::create([
            'judul' => $request->judul,
        ]);

        return redirect()->route('kategori-katalog.index')->with('success', 'data berhasil ditambahkan');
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
        $kategorikatalog = KategoriKatalog::FindorFail($id);
        return view('back-end.pages.kategori-katalog.edit', compact('kategorikatalog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|string',
        ]);

        $kategorikatalog = KategoriKatalog::findOrFail($id);
        $kategorikatalog->judul = $request->judul;

        $kategorikatalog->save();

        return redirect()->route('kategori-katalog.index')->with('success', 'data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategorikatalog = KategoriKatalog::FindorFail($id);
        $kategorikatalog->delete();

        return redirect()->back()->with('success', 'data berhasil dihapus');
    }
}
