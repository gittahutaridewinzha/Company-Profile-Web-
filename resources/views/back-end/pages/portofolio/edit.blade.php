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
                                    <h3 class="m-0">Edit Portfolio</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form action="{{ route('portfolio.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">

                                    <div class="mb-3">
                                        <label for="jenis_hunian_id" class="form-label">Jenis Hunian</label>
                                        <input type="text" class="form-control" id="jenis_hunian_id" name="jenis_hunian_id" value="{{ old('jenis_hunian_id', $portfolio->jenishunian->name) }}" disabled >
                                    </div>

                                    <div class="mb-3">
                                        <label for="judul" class="form-label">Judul</label>
                                        <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $portfolio->judul) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ $portfolio->deskripsi }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="thumbnail" class="form-label">Thumbnail</label>
                                        <input type="file" class="form-control" id="thumbnail" name="thumbnail">
                                        @if ($portfolio->thumbnail)
                                            <div class="mt-2">
                                                <img src="{{ asset('images/portfolio/' . $portfolio->thumbnail) }}" alt="Gambar Blog" width="150">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label for="total_harga" class="form-label">Total Harga</label>
                                        <input type="text" class="form-control" id="total_harga" name="total_harga" value="{{ old('total_harga', $portfolio->total_harga) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="lokasi" class="form-label">Lokasi</label>
                                        <input type="text" class="form-control" id="lokasi" name="lokasi" value="{{ old('lokasi', $portfolio->lokasi) }}">
                                    </div>

                                </div>

                                <!-- Tombol Simpan & Batal -->
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('portfolio.index') }}" class="btn btn-secondary">Batal</a>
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
        CKEDITOR.replace('deskripsi');
    </script>
</section>

@endsection
