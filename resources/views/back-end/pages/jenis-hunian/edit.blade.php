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
                                    <h3 class="m-0">Update Jenis Hunian </h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <form action="{{ route('jenis-hunian.update', $jenishunian->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="title" class="form-label">Jenis Hunian</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $jenishunian->name) }}" required>
                                </div>



                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('jenis-hunian.index') }}" class="btn btn-secondary">Kembali</a>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
