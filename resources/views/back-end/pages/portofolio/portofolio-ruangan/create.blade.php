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
                                    <h3 class="m-0">Ruangan</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form action="{{ route('ruangan-porto.store') }}" method="POST" enctype="multipart/form-data">

                                @csrf
                                <div class="row">
                                    <!-- Pilih Tempat -->

                                    <div class="col-md-12 mb-3">
                                        <label for="portfolio_id" class="form-label">Portfolio</label>
                                        <input type="text" class="form-control" value="{{ $portfolio->judul }}" disabled>
                                        <input type="hidden" name="portfolio_id" value="{{ $portfolio->id }}">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="ruangan_idt" class="form-label">Pilih Ruangan</label>
                                        <select class="form-control" id="ruangan_id" name="ruangan_id" required>
                                            <option value="">Pilih Ruangan</option>
                                            @foreach ($ruangan as $r)
                                                <option value="{{ $r->id }}">{{ $r->ruangan }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="file" class="form-label">Gambar</label>
                                        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="subtitle" class="form-label">Harga</label>
                                        <input type="text" name="harga" class="form-control" id="harga" required>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="subtitle" class="form-label">Cat</label>
                                        <input type="text" name="cat" class="form-control" id="cat" required>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="subtitle" class="form-label">Furniture</label>
                                        <input type="text" name="furniture" class="form-control" id="furniture" required>
                                    </div>
                                </div>

                                <!-- Tombol Submit -->
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('portfolio.index') }}" class="btn btn-secondary">Batal</a>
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
        CKEDITOR.replace('deskripsi');
    </script>
@endsection
