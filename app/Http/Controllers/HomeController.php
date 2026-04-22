<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\Blog;
use App\Models\Comparison;
use App\Models\JenisHunian;
use App\Models\Portfolio;
use App\Models\Testimoni;
use App\Models\Whychooseus;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil data jenis hunian dari database
        $jenisHunians = JenisHunian::all();
        $testimoni = Testimoni::latest()->take(2)->get();
        $blogs = Blog::orderBy('tanggal_terbit', 'desc')->take(4)->get();
        $about = AboutUs::first();
        $whychooseusList = Whychooseus::take(3)->get();




        $jenis = $request->get('jenis');

        $comparison = Comparison::first();


        $portfolios = Portfolio::when($jenis, function ($query) use ($jenis) {
            return $query->where('jenis_hunian_id', $jenis);
        })->get();


        return view('front-end.pages.home', compact('jenisHunians', 'portfolios','comparison', 'testimoni', 'blogs', 'about', 'whychooseusList'));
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
