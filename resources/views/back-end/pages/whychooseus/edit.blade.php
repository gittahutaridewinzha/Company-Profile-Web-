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
                                    <h3 class="m-0">Edit</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form action="{{ route('whychooseus.update', $whychooseus->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">

                                    <div class="mb-3">
                                        <label for="judul" class="form-label">Text</label>
                                        <input type="text" class="form-control" id="text" name="text" value="{{ old('text', $whychooseus->text) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="gambar" class="form-label">Gambar</label>
                                        <input type="file" class="form-control" id="gambar" name="gambar">
                                        @if ($whychooseus->gambar)
                                            <div class="mt-2">
                                                <img src="{{ asset('images/whychooseus/' . $whychooseus->gambar) }}" alt="Gambar Blog" width="150">
                                            </div>
                                        @endif
                                    </div>



                                </div>

                                <!-- Tombol Simpan & Batal -->
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('whychooseus.index') }}" class="btn btn-secondary">Batal</a>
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
