<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::all();
        return view('back-end.pages.blog.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back-end.pages.blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'meta_deskripsi' => 'nullable|string|max:160',
            'meta_kata_kunci' => 'nullable|string|max:255',
            'tanggal_terbit' => 'nullable|date',
        ]);

        $namaFile = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/blog'), $namaFile);
        }

        Blog::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $namaFile,
            'meta_deskripsi' => $request->meta_deskripsi,
            'meta_kata_kunci' => $request->meta_kata_kunci,
            'tanggal_terbit' => $request->tanggal_terbit,
        ]);

        return redirect()->route('admin-blog.index')->with('success', 'Blog berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blog = Blog::FindorFail($id);
        return view('back-end.pages.blog.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_terbit' => 'required|date',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'meta_deskripsi' => 'nullable|string|max:255',
            'meta_kata_kunci' => 'nullable|string|max:255',
        ]);

        // Ambil data blog berdasarkan ID
        $blog = Blog::findOrFail($id);

        // Update data
        $blog->judul = $request->judul;
        $blog->tanggal_terbit = $request->tanggal_terbit;
        $blog->isi = $request->isi;
        $blog->meta_deskripsi = $request->meta_deskripsi;
        $blog->meta_kata_kunci = $request->meta_kata_kunci;

        if ($request->hasFile('gambar')) {

            if ($blog->gambar) {
                $gambarPath = public_path('images/blog/' . $blog->gambar);
                if (file_exists($gambarPath)) {
                    unlink($gambarPath);
                }
            }


            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/blog/'), $namaFile);

            $blog->gambar = $namaFile;
        }

        $blog->save();

        return redirect()->route('admin-blog.index')->with('success', 'Blog berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        //
    }
}
