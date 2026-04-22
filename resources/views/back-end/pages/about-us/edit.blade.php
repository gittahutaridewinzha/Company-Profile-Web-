@extends('back-end.layouts.main')

@section('content')
    <section class="main_content dashboard_part large_header_bg">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="main_content_iner">
            <div class="container-fluid p-0">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h5 class="m-0">Konfigurasi</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="white_card_body">
                                <form action="{{ route('admin-about-us.update', $aboutus->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">

                                        <div class="col-md-6 mb-3">
                                            <label for="thumbnail" class="form-label">Thumbnail</label>
                                            <textarea name="thumbnail" class="form-control" id="thumbnail" rows="3" required>{{ $aboutus->thumbnail }}</textarea>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="judul" class="form-label">Judul</label>
                                            <textarea name="judul" class="form-control" id="judul" rows="3" required>{{ $aboutus->judul }}</textarea>
                                        </div>

                                        <!-- Logo -->
                                        <div class="col-md-12 mb-3">
                                            <label for="logo">Photo</label>
                                            <input type="file" class="form-control" id="gambar" name="gambar">
                                            @if ($aboutus->gambar)
                                                <div class="mt-2">
                                                    <img src="{{ asset('images/about/' . $aboutus->gambar) }}"
                                                        style="max-width: 150px;">
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="tentang_kami" class="form-label">Tentang Kami</label>
                                            <textarea class="form-control" name="tentang_kami" id="tentang_kami" rows="3" required>{{ $aboutus->tentang_kami }}</textarea>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="visi" class="form-label">Visi</label>
                                            <textarea class="form-control" name="visi" id="visi" rows="3" required>{{ $aboutus->visi }}</textarea>
                                        </div>


                                        <div class="col-md-6 mb-3">
                                            <label for="keunggulan" class="form-label">keunggulan</label>
                                            <textarea class="form-control" name="keunggulan" id="keunggulan" rows="3" required>{{ $aboutus->keunggulan }}</textarea>
                                        </div>


                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <a href="{{ route('admin-about-us.index') }}" class="btn btn-secondary">Batal</a>
                                        <button type="submit" class="btn btn-success">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12"></div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('visi');
        CKEDITOR.replace('keunggulan');
        CKEDITOR.replace('tentang_kami');
    </script>
@endsection
