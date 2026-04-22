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
                                        <h3 class="m-0">Tambah Revisi</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="white_card_body">
                                <form action="{{ route('revisi.store', ['project_id' => $project->id]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="project_id" value="{{ $project->id }}">

                                    <div class="form-group">
                                        <label for="judul">Judul Revisi</label>
                                        <input type="text" name="judul" id="judul" class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="deskripsi">Deskripsi Revisi</label>
                                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="status">Status Revisi</label>
                                        <select name="status" id="status" class="form-control" required>
                                            <option value="proses">Proses</option>
                                            <option value="selesai">Selesai</option>
                                        </select>
                                    </div>

                                    <button type="submit" class="btn btn-primary mt-4">Simpan Revisi</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('deskripsi');
    </script>
@endsection
