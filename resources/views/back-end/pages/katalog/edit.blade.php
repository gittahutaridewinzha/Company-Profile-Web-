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
                                        <h3 class="m-0">Edit Katalog</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="white_card_body">
                                <form action="{{ route('katalog.update', $katalog->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="title" class="form-label">Judul</label>
                                        <input type="text" class="form-control" id="judul" name="judul"
                                            value="{{ $katalog->judul }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="city_id" class="form-label">Jenis Hunian</label>
                                        <select class="form-control" id="jenis_hunian_id" name="jenis_hunian_id" required>
                                            <option value="">Pilih Jenis</option>
                                            @foreach ($jenishunian as $j)
                                            <option value="{{ $j->id }}" {{ old('jenis_hunian_id', $katalog->jenis_hunian_id) == $j->id ? 'selected' : '' }}

                                                    {{ $katalog->jenis_hunian_id == $j->jenis_hunian_id ? 'selected' : '' }}>
                                                    {{ $j->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="cabang_id" class="form-label">Ruangan</label>
                                        <select class="form-control" id="ruangan_id" name="ruangan_id" required>
                                            <option value="">Pilih Ruangan</option>
                                            @foreach ($ruangan as $r)
                                            <option value="{{ $r->id }}" {{ old('ruangan_id', $katalog->ruangan_id) == $r->id ? 'selected' : '' }}>
                                                {{ $r->ruangan }}
                                            </option>

                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="cabang_id" class="form-label">Kategori</label>
                                        <select class="form-control" id="kategori_katalog_id" name="kategori_katalog_id" required>
                                            <option value="">Pilih Kategori</option>
                                            @foreach ($kategori as $k)
                                            <option value="{{ $k->id }}" {{ old('kategori_katalog_id', $katalog->kategori_katalog_id) == $k->id ? 'selected' : '' }}>
                                                {{ $k->judul }}
                                            </option>

                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ $katalog->deskripsi }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Harga</label>
                                        <input type="number" class="form-control" id="harga" name="harga"
                                            min="0" value="{{ $katalog->harga }}" required>
                                    </div>

                                    <!-- Gambar Event -->
                                    <div class="mb-3">
                                        <label for="images" class="form-label">Gambar Event</label>
                                        <div>
                                            @php
                                                $fileKatalog = \App\Models\FileKatalog::where(
                                                    'katalog_id',
                                                    $katalog->id,
                                                )->get();
                                            @endphp

                                            @if ($fileKatalog->isNotEmpty())
                                                @foreach ($fileKatalog as $fileKatalog)
                                                    <div class="mb-3 border p-2">
                                                        <p>Gambar saat ini:</p>
                                                        <img src="{{ asset('images/katalog/' . $fileKatalog->gambar) }}"
                                                            alt="Gambar Event" class="img-fluid mb-2" width="200">

                                                        <!-- Ganti Gambar -->
                                                        <label for="image_{{ $fileKatalog->id }}" class="form-label">Ganti
                                                            Gambar</label>
                                                        <input type="file" class="form-control"
                                                            id="image_{{ $fileKatalog->id }}"
                                                            name="edit_images[{{ $fileKatalog->id }}]">
                                                        <small class="text-muted" style="font-size: 12px;">Kosongkan jika
                                                            tidak ingin mengganti.</small>

                                                        <!-- Hapus Gambar -->
                                                        <div class="form-check mt-2">
                                                            <input type="checkbox" class="form-check-input" id="delete_{{ $fileKatalog->id }}" name="delete_images[]" value="{{ $fileKatalog->id }}">
                                                            <label class="form-check-label text-danger" for="delete_{{ $fileKatalog->id }}">Hapus gambar ini</label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p>Tidak ada gambar</p>
                                            @endif
                                        </div>


                                    </div>





                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('katalog.index') }}" class="btn btn-secondary">Kembali</a>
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

    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('deskripsi');
    </script>
@endsection
