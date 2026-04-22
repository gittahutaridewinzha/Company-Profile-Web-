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
                                    <h3 class="m-0">Edit Ruangan</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form action="{{ route('ruangan-porto.update', $ruangan->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">

                                    <div class="mb-3">
                                        <label for="ruangan_id" class="form-label">ruangan</label>
                                        <select class="form-control" id="ruangan_id" name="ruangan_id" required>
                                            <option value="">Pilih Ruangan</option>
                                            @foreach ($daftarRuangan as $r)
                                            <option value="{{ $r->id }}" {{ old('ruangan_id', $ruangan->ruangan_id) == $r->id ? 'selected' : '' }}>
                                                {{ $r->ruangan }}
                                            </option>
                                        @endforeach

                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ $ruangan->deskripsi }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="thumbnail" class="form-label">gambar</label>
                                        <input type="file" class="form-control" id="gambar" name="gambar">
                                        @if ($ruangan->gambar)
                                            <div class="mt-2">
                                                <img src="{{ asset('asset/ruangan/' . $ruangan->gambar) }}" alt="Gambar Blog" width="150">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label for="harga" class="form-label">Harga</label>
                                        <input type="text" class="form-control" id="harga" name="harga" value="{{ old('harga', $ruangan->harga) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="harga" class="form-label">Cat</label>
                                        <input type="text" class="form-control" id="cat" name="cat" value="{{ old('cat', $ruangan->cat) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="harga" class="form-label">Furniture</label>
                                        <input type="text" class="form-control" id="furniture" name="furniture" value="{{ old('furniture', $ruangan->furniture) }}">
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
