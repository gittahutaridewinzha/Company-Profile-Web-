<?php

namespace App\Http\Controllers;

use App\Models\Testimoni;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;

class TestimoniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimoni =  Testimoni::all();
        return view('back-end.pages.testimoni.index', compact('testimoni'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back-end.pages.testimoni.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'photo'=>'nullable|image|mimes:jpeg,png,jpg,gif',
            'nama'=>'required|string',
            'komentar' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $namaFile = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/testimoni'), $namaFile);
        }

        Testimoni::create([
            'photo'=>$namaFile,
            'nama'=>$request->nama,
            'komentar' => $request->komentar,
            'rating' => $request->rating,

        ]);

        return redirect()->route('testimoni.index')->with('success', 'data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Testimoni $testimoni)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $testimoni = Testimoni::FindorFail($id);
        return view('back-end.pages.testimoni.edit', compact('testimoni'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'photo'=>'nullable|image|mimes:jpeg,png,jpg,gif',
            'nama'=>'required|string',
            'komentar' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);
        

        $testimoni = Testimoni::FindorFail($id);

        $testimoni->nama = $request->nama;
        $testimoni->komentar = $request->komentar;
        $testimoni->rating = $request->rating;


        if ($request->hasFile('photo')) {

            if ($testimoni->photo) {
                $gambarPath = public_path('images/blog/' . $testimoni->photo);
                if (file_exists($gambarPath)) {
                    unlink($gambarPath);
                }
            }


            $file = $request->file('photo');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/testimoni/'), $namaFile);

            $testimoni->photo = $namaFile;
        }

        $testimoni->save();

        return redirect()->route('testimoni.index')->with('success', 'data berhasil diupdate');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testimoni $testimoni)
    {
        //
    }
}
