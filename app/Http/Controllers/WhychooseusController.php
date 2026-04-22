<?php

namespace App\Http\Controllers;

use App\Models\Whychooseus;
use Illuminate\Http\Request;

class WhychooseusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $whychooseus = Whychooseus::all();
        return view('back-end.pages.whychooseus.index', compact('whychooseus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back-end.pages.whychooseus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'text'=>'required|string',
            'gambar'=>'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        $namaFile = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/whychooseus'), $namaFile);
        }

        Whychooseus::create([
            'text'=>$request->text,
            'gambar'=>$namaFile,
        ]);

        return redirect()->route('whychooseus.index')->with('success', 'data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Whychooseus $whychooseus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $whychooseus = Whychooseus::FindorFail($id);
        return view('back-end.pages.whychooseus.edit', compact('whychooseus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'text'=>'required|string',
            'gambar'=>'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        $whychooseus = Whychooseus::findorFail($id);

        $whychooseus->text = $request->text;

        if ($request->hasFile('gambar')) {

            if ($whychooseus->gambar) {
                $gambarPath = public_path('images/whychooseus/' . $whychooseus->gambar);
                if (file_exists($gambarPath)) {
                    unlink($gambarPath);
                }
            }


            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/whychooseus/'), $namaFile);

            $whychooseus->gambar = $namaFile;
        }

        $whychooseus->save();

        return redirect()->route('whychooseus.index')->with('success', 'data berhasil diupdate');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Whychooseus $whychooseus)
    {
        //
    }
}
