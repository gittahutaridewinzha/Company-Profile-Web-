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
                                    <h3 class="m-0 text-center">Edit Data</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form action="{{ route('comparison.update', $comparison->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Reality Upload -->
                                <div class="form-group mb-4">
                                    <label for="reality" class="font-weight-bold">Reality</label>
                                    <input type="file" class="form-control-file @error('reality') is-invalid @enderror" id="reality" name="reality">
                                    @error('reality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Old Reality Image -->
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold">Gambar Lama (Reality)</label><br>
                                    @if ($comparison->reality)
                                        <img src="{{ asset('images/comparison/' . $comparison->reality) }}" alt="gambar reality" class="img-thumbnail" style="max-width: 150px;">
                                    @else
                                        <p class="text-muted">Gambar tidak tersedia</p>
                                    @endif
                                </div>

                                <!-- Render Upload -->
                                <div class="form-group mb-4">
                                    <label for="render" class="font-weight-bold">Render</label>
                                    <input type="file" class="form-control-file @error('render') is-invalid @enderror" id="render" name="render">
                                    @error('render')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Old Render Image -->
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold">Gambar Lama (Render)</label><br>
                                    @if ($comparison->render)
                                        <img src="{{ asset('images/comparison/' . $comparison->render) }}" alt="gambar render" class="img-thumbnail" style="max-width: 150px;">
                                    @else
                                        <p class="text-muted">Gambar tidak tersedia</p>
                                    @endif
                                </div>

                                <div class="d-flex justify-content-between">

                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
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
