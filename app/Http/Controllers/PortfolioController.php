<?php

namespace App\Http\Controllers;

use App\Models\JenisHunian;
use App\Models\Portfolio;
use App\Models\PortRuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $portfolio = Portfolio::all();
        $jenishunian = JenisHunian::all();
        return view('back-end.pages.portofolio.index', compact('portfolio', 'jenishunian'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenishunian = JenisHunian::all();
        return view('back-end.pages.portofolio.create', compact('jenishunian'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        try {
            Log::info('Memulai proses validasi data inputan portofolio.');

            $request->validate([
                'jenis_hunian_id' => 'required|exists:jenis_hunian,id',
                'judul' => 'required|string',
                'deskripsi' => 'required|string',
                'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif',
                'total_harga' => 'required|string',
                'lokasi' => 'required|string',
            ]);

            Log::info('Validasi berhasil. Lanjut ke proses upload thumbnail.');

            $namaFile = null;
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $namaFile = time() . '_' . $file->getClientOriginalName();

                Log::info('Nama file thumbnail yang akan disimpan: ' . $namaFile);

                $file->move(public_path('images/portfolio/'), $namaFile);

                Log::info('Thumbnail berhasil dipindahkan ke folder public.');
            } else {
                Log::warning('Request tidak memiliki file thumbnail.');
            }

            Log::info('Mulai menyimpan data ke database.');

            Portfolio::create([
                'jenis_hunian_id' => $request->jenis_hunian_id,
                'judul' => $request->judul, // HATI-HATI sebelumnya kamu salah: `$request->jenis`
                'deskripsi' => $request->deskripsi,
                'thumbnail' => $namaFile,
                'total_harga' => $request->total_harga,
                'lokasi' => $request->lokasi,
            ]);

            Log::info('Data portofolio berhasil disimpan ke database.');

            return redirect()->route('portfolio.index')->with('success', 'Data berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan portofolio: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $portfolio = Portfolio::with(['jenishunian', 'ruangans.ruangan'])->findOrFail($id);
        return view('back-end.pages.portofolio.detail', compact('portfolio'));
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
        $request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'total_harga' => 'required|string',
            'lokasi' => 'required|string',
        ]);

        $portfolio = Portfolio::FindorFail($id);

        $portfolio->judul = $request->judul;
        $portfolio->deskripsi = $request->deskripsi;
        $portfolio->total_harga = $request->total_harga;
        $portfolio->lokasi = $request->lokasi;

        if ($request->hasFile('thumbnail')) {
            if ($portfolio->thumbnail) {
                $gambarPath = public_path('images/portfolio/' . $portfolio->thumbnail);
                if (file_exists($gambarPath)) {
                    unlink($gambarPath);
                }
            }

            $file = $request->file('thumbnail');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/portfolio/'), $namaFile);

            $portfolio->thumbnail = $namaFile;
        }

        $portfolio->save();

        return redirect()->route('portfolio.index')->with('success', 'data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Portfolio $portfolio)
    {
        //
    }
}
