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
                                        <h3 class="m-0">Tambah Testimoni</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="white_card_body">
                                <form action="{{ route('testimoni.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf


                                    <div class="row">
                                        <div class="mb-3">
                                            <label for="photo" class="form-label">Photo</label>
                                            <input type="file" class="form-control" id="photo" name="photo">
                                        </div>
                                    </div>


                                        <div class="row">
                                            <div class="mb-3">
                                                <label for="nama" class="form-label">Nama</label>
                                                <input type="text" class="form-control" id="nama" name="nama"
                                                    required>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="mb-3">
                                                <label for="komentar" class="form-label">Komentar</label>
                                                <textarea name="komentar" class="form-control" id="komentar" rows="3" required></textarea>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="mb-3">
                                                <label class="form-label">Beri Rating</label>
                                                <div id="ratingStars">
                                                    <i class="fa fa-star" data-value="1"></i>
                                                    <i class="fa fa-star" data-value="2"></i>
                                                    <i class="fa fa-star" data-value="3"></i>
                                                    <i class="fa fa-star" data-value="4"></i>
                                                    <i class="fa fa-star" data-value="5"></i>
                                                </div>
                                                <input type="hidden" name="rating" id="ratingValue" value="0">
                                            </div>
                                        </div>

                                        <!-- Tombol Simpan & Batal -->
                                        <div class="d-flex justify-content-between mt-4">
                                            <a href="{{ route('testimoni.index') }}" class="btn btn-secondary">Batal</a>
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const stars = document.querySelectorAll("#ratingStars i");
            const ratingValue = document.getElementById("ratingValue");

            stars.forEach(star => {
                star.addEventListener("click", function() {
                    const value = this.getAttribute("data-value");
                    ratingValue.value = value;
                    stars.forEach(s => s.classList.remove("active"));
                    for (let i = 0; i < value; i++) {
                        stars[i].classList.add("active");
                    }
                });
            });
        });
    </script>
@endsection
