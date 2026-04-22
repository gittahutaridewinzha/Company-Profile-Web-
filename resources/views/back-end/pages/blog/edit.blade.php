@extends('back-end.layouts.main')

@section('content')

<section class="main_content dashboard_part large_header_bg">
    <div class="main_content_iner">
        <div class="container-fluid p-0">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <h3 class="m-0">Edit Blog</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form action="{{ route('admin-blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">

                                    <div class="mb-3">
                                        <label for="judul" class="form-label">Judul</label>
                                        <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $blog->judul) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input type="date" class="form-control" id="tanggal_terbit" name="tanggal_terbit"
                                        value="{{ old('tanggal_terbit', \Carbon\Carbon::parse($blog->tanggal_terbit)->format('Y-m-d')) }}" required>


                                    </div>

                                    <div class="mb-3">
                                        <label for="isi" class="form-label">Isi Blog</label>
                                        <textarea class="form-control" id="isi" name="isi" rows="3">{{ old('isi', $blog->isi) }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="gambar" class="form-label">Gambar</label>
                                        <input type="file" class="form-control" id="gambar" name="gambar">
                                        @if ($blog->gambar)
                                            <div class="mt-2">
                                                <img src="{{ asset('images/blog/' . $blog->gambar) }}" alt="Gambar Blog" width="150">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label for="meta_deskripsi" class="form-label">Meta Deskripsi</label>
                                        <input type="text" class="form-control" id="meta_deskripsi" name="meta_deskripsi" value="{{ old('meta_deskripsi', $blog->meta_deskripsi) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="meta_keyword" class="form-label">Meta Keyword</label>
                                        <input type="text" class="form-control" id="meta_kata_kunci" name="meta_kata_kunci" value="{{ old('meta_kata_kunci', $blog->meta_kata_kunci) }}">
                                    </div>

                                </div>

                                <!-- Tombol Simpan & Batal -->
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('admin-blog.index') }}" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-success">Perbarui</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-12"></div>
            </div>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('isi');
    </script>
</section>

@endsection
