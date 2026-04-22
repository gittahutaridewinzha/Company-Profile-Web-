<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\PortRuangan;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Queue\Jobs\RedisJob;

class PortRuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $portruangan = PortRuangan::all();
        $portfolio = Portfolio::findOrFail($request->portfolio_id);
        $ruangan = Ruangan::all();
        return view('back-end.pages.portofolio.portofolio-ruangan.create', compact('portruangan', 'portfolio', 'ruangan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'portfolio_id'=>'required|exists:portfolio,id',
            'ruangan_id'=>'required|exists:ruangan,id',
            'deskripsi'=>'required|string',
            'gambar'=>'required|image|mimes:jpeg,png,jpg,gif',
            'harga'=>'required|string',
            'cat'=>'required|string',
            'furniture'=>'required|string',
            
        ]);

        $namaFile = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('asset/ruangan'), $namaFile);
        }

        PortRuangan::create([
            'portfolio_id'=>$request->portfolio_id,
            'ruangan_id'=>$request->ruangan_id,
            'deskripsi'=>$request->deskripsi,
            'gambar'=>$namaFile,
            'harga'=>$request->harga,
            'cat'=>$request->cat,
            'furniture'=>$request->furniture,
        ]);

        return redirect()->route('portfolio.index')->with('success', 'data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $portfolio = Portfolio::FindorFail($id);
        $portruangan =  PortRuangan::FindorFail($id);
        return view('back-end.pages.portofolio.detail', compact('portfolio', 'portruangan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ruangan = PortRuangan::FindorFail($id);
        $daftarRuangan = Ruangan::all();
        return view('back-end.pages.portofolio.portofolio-ruangan.edit', compact('ruangan', 'daftarRuangan'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'ruangan_id'=>'required|exists:ruangan,id',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'harga' => 'required|string',
            'cat'=>'required|string',
            'furniture'=>'required|string',
            
        ]);

        $ruangan = PortRuangan::FindorFail($id);

        $ruangan->ruangan_id = $request->ruangan_id;
        $ruangan->deskripsi =  $request->deskripsi;
        $ruangan->harga =$request->harga;
        $ruangan->cat = $request->cat;
        $ruangan->furniture = $request->furniture;


        if ($request->hasFile('gambar')) {

            if ($ruangan->gambar) {
                $gambarPath = public_path('asset/ruangan/' . $ruangan->gambar);
                if (file_exists($gambarPath)) {
                    unlink($gambarPath);
                }
            }


            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('asset/ruangan/'), $namaFile);

            $ruangan->gambar = $namaFile;
        }

        $ruangan->save();

        return redirect()->route('portfolio.show', $ruangan->portfolio_id)->with('success', 'Data berhasil diupdate');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ruangan = PortRuangan::FindorFail($id);
        $ruangan->delete();

        return redirect()->back()->with('success', 'data berhasil dihapus');
    }
}
