<?php

namespace App\Http\Controllers;

use App\Models\Config;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $config = Config::first();
        return view('back-end.pages.konfigurasi.edit', compact('config'));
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
    public function show(Config $config)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Config $config)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $config = Config::where('id', $id)->first();

        $request->validate([
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'favicon' => 'nullable|image|mimes:png,jpg,jpeg,ico|max:1024',
            'email' => 'required|email',
            'alamat' => 'required|string',
            'no_telp' => 'required|string',
            'maps' => 'required|string',
        ]);

        // Update logo jika ada
        if ($request->hasFile('logo')) {
            $logoFile = $request->file('logo');
            $logoName = time() . '_logo.' . $logoFile->getClientOriginalExtension();
            $logoFile->move(public_path('images/config'), $logoName);
            $config->logo = $logoName;
        }

        // Update favicon jika ada
        if ($request->hasFile('favicon')) {
            $faviconFile = $request->file('favicon');
            $faviconName = time() . '_favicon.' . $faviconFile->getClientOriginalExtension();
            $faviconFile->move(public_path('images/config'), $faviconName);
            $config->favicon = $faviconName;
        }

        $config->email = $request->email;
        $config->alamat = $request->alamat;
        $config->no_telp = $request->no_telp;
        $config->maps = $request->maps;

        $config->save();

        return redirect()->back()->with('success', 'Konfigurasi berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Config $config)
    {
        //
    }
}
