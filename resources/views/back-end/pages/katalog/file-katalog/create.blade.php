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
                                    <h3 class="m-0">Tambah Gambar</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form action="{{ route('file-katalog.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="katalog_id" class="form-label">Katalog</label>
                                    <input type="text" class="form-control" value="{{ $katalog->judul }}" disabled>
                                    <input type="hidden" name="katalog_id" value="{{ $katalog->id }}">
                                </div>
                                <div class="mb-3">
                                    <label for="file" class="form-label">Upload File</label>
                                    <input type="file" class="form-control" name="gambar" required>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('file-katalog.index') }}" class="btn btn-secondary">Kembali</a>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
