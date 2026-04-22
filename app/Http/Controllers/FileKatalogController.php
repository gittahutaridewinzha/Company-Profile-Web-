<?php

namespace App\Http\Controllers;

use App\Models\FileKatalog;
use App\Models\Katalog;
use Illuminate\Http\Request;

class FileKatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $katalog = Katalog::findOrFail($request->katalog_id);
        return view('back-end.pages.katalog.file-katalog.create', compact('katalog'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'katalog_id' => 'required|exists:katalog,id',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);

        $namaFile = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/katalog'), $namaFile);
        }

        FileKatalog::create([
            'katalog_id'=>$request->katalog_id,
            'gambar'=>$namaFile,
        ]);


        return redirect()->route('katalog.index')->with('success', 'data berhasil ditambahkan');


    }

    /**
     * Display the specified resource.
     */
    public function show(FileKatalog $fileKatalog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FileKatalog $fileKatalog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FileKatalog $fileKatalog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FileKatalog $fileKatalog)
    {
        //
    }
}
