<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aboutus = AboutUs::first();
        return view('back-end.pages.about-us.edit', compact('aboutus'));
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
    public function show(AboutUs $aboutUs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AboutUs $aboutUs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'thumbnail' => 'required|string',
            'judul' => 'required|string',
            'visi' => 'required|string',
            'keunggulan' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tentang_kami' => 'required|string',
        ]);

        $aboutus = AboutUs::where('id', $id)->first();


        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($aboutus->gambar && file_exists(public_path('images/about/' . $aboutus->gambar))) {
                unlink(public_path('images/about/' . $aboutus->gambar));
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/about'), $namaFile);
            $aboutus->gambar = $namaFile;
        }


        $aboutus->thumbnail = $request->thumbnail;
        $aboutus->judul = $request->judul;
        $aboutus->visi = $request->visi;
        $aboutus->keunggulan = $request->keunggulan;
        $aboutus->tentang_kami = $request->tentang_kami;
        $aboutus->save();

        return redirect()->route('admin-about-us.index')->with('success', 'Data About Us berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AboutUs $aboutUs)
    {
        //
    }
}
