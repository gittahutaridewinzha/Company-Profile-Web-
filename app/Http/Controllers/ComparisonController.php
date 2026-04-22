<?php

namespace App\Http\Controllers;

use App\Models\Comparison;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
class ComparisonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comparison = Comparison::first();
        return view('back-end.pages.comparison.edit', compact('comparison'));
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
    public function show(Comparison $comparison)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comparison $comparison) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'reality' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'render' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $comparison = Comparison::where('id', $id)->first(); // Menggunakan first() untuk mengambil data
        if (!$comparison) {
            return redirect()->route('comparison.index')->with('error', 'Data tidak ditemukan.');
        }

        // Cek jika ada file 'reality' yang diupload
        if ($request->hasFile('reality')) {
            // Hapus file lama jika ada
            if ($comparison->reality && File::exists(public_path('images/comparison/' . $comparison->reality))) {
                File::delete(public_path('images/comparison/' . $comparison->reality));
            }

            // Upload file baru
            $realityFile = $request->file('reality');
            $realityFileName = time() . '_reality.' . $realityFile->getClientOriginalExtension();
            $realityFile->move(public_path('images/comparison'), $realityFileName);
            $comparison->reality = $realityFileName;
        }

        // Cek jika ada file 'render' yang diupload
        if ($request->hasFile('render')) {
            // Hapus file lama jika ada
            if ($comparison->render && File::exists(public_path('images/comparison/' . $comparison->render))) {
                File::delete(public_path('images/comparison/' . $comparison->render));
            }

            // Upload file baru
            $renderFile = $request->file('render');
            $renderFileName = time() . '_render.' . $renderFile->getClientOriginalExtension();
            $renderFile->move(public_path('images/comparison'), $renderFileName);
            $comparison->render = $renderFileName;
        }

        // Simpan perubahan ke database
        $comparison->save();

        // Redirect kembali ke halaman index
        return redirect()->route('comparison.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comparison $comparison)
    {
        //
    }
}
