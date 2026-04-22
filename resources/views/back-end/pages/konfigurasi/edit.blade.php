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
                                <form action="{{ route('config.update', $config->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">

                                        <!-- Logo -->
                                        <div class="col-md-6 mb-3">
                                            <label for="logo">Logo</label>
                                            <input type="file" class="form-control" id="logo" name="logo">
                                            @if ($config->logo)
                                                <div class="mt-2">
                                                    <img src="{{ asset('images/config/' . $config->logo) }}"
                                                        style="max-width: 150px;">
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Favicon -->
                                        <div class="col-md-6 mb-3">
                                            <label for="favicon">Favicon</label>
                                            <input type="file" class="form-control" id="favicon" name="favicon">
                                            @if ($config->favicon)
                                                <div class="mt-2">
                                                    <img src="{{ asset('images/config/' . $config->favicon) }}"
                                                        style="max-width: 64px;">
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" id="email"
                                                value="{{ $config->email }}" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="no_telp" class="form-label">No_telp</label>
                                            <input type="no_telp" name="no_telp" class="form-control" id="no_telp"
                                                value="{{ $config->no_telp }}" required>
                                        </div>

                                        <!-- Alamat -->
                                        <div class="col-md-6 mb-3">
                                            <label for="alamat" class="form-label">Alamat</label>
                                            <textarea name="alamat" class="form-control" id="alamat" rows="3" required>{{ $config->alamat }}</textarea>
                                        </div>

                                        <!-- Maps -->
                                        <div class="col-md-6 mb-3">
                                            <label for="maps" class="form-label">Embed Maps</label>
                                            <textarea name="maps" class="form-control" id="maps" rows="5">{{ $config->maps }}</textarea>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <a href="{{ route('config.index') }}" class="btn btn-secondary">Batal</a>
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
