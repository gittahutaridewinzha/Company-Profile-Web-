<?php

namespace App\Http\Controllers;

use App\Models\JenisHunian;
use App\Models\Portfolio;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class Portofoliopage extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Portfolio::with(['jenishunian', 'ruangans']);

        if ($request->filled('jenis')) {
            $query->where('jenis_hunian_id', $request->jenis);
        }

        if ($request->filled('ruangan')) {
            $query->whereHas('ruangans', function ($q) use ($request) {
                // Cari berdasarkan nama ruangan
                $q->where('id', $request->ruangan);
            });
        }

        $portfolios = $query->get();
        $jenisHunians = JenisHunian::all();
        $ruangans = Ruangan::all(); // Ambil semua data ruangan

        return view('front-end.pages.portfolio', compact('portfolios', 'jenisHunians', 'ruangans'));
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
        $portfolio = Portfolio::with(['jenishunian', 'ruangans.ruangan'])
        ->where('slug', $slug)
        ->firstOrFail();

        return view('front-end.pages.detail-portfolio', compact('portfolio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $portfolio = Portfolio::FindorFail($id);
        return view('back-end.pages.portofolio.edit', compact('portfolio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
