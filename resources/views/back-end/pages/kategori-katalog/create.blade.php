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
                                    <h3 class="m-0">Tambah Kategori Katalog</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form action="{{ route('kategori-katalog.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Kategori</label>
                                        <input type="text" class="form-control" id="judul" name="judul" required>
                                    </div>
                                </div>

                                <!-- Tombol Simpan & Batal -->
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('kategori-katalog.index') }}" class="btn btn-secondary">Batal</a>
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

@endsection
