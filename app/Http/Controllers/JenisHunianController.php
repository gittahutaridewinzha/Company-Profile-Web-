<?php

namespace App\Http\Controllers;

use App\Models\JenisHunian;
use Dotenv\Util\Str;
use Illuminate\Http\Request;

class JenisHunianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenishunian = JenisHunian::all();
        return view('back-end.pages.jenis-hunian.index', compact('jenishunian'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back-end.pages.jenis-hunian.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string',
        ]);

        JenisHunian::create([
            'name' => $request->name,
        ]);

        return redirect()->route('jenis-hunian.index')->with('success', 'data berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(JenisHunian $jenisHunian)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jenishunian =JenisHunian::FindorFail($id);
        return view('back-end.pages.jenis-hunian.edit', compact('jenishunian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string',
         ]);

         $jenishunian = JenisHunian::findOrFail($id);
         $jenishunian->name = $request->name;

         $jenishunian->save();

         return redirect()->route('jenis-hunian.index')->with('success', 'data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jenishunian = JenisHunian::FindorFail($id);
        $jenishunian->delete();

        return redirect()->back()->with('success', 'data berhasil dihapus');
    }
}
