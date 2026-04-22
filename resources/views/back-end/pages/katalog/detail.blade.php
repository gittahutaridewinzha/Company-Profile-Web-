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
                                    <h3 class="m-0">Detail Katalog</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Judul Katalog</th>
                                    <td>{{ $katalog->judul }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Hunian</th>
                                    <td>{{ $katalog->jenishunian->name }}</td>
                                </tr>
                                <tr>
                                    <th>Ruangan</th>
                                    <td>{{ $katalog->ruangan->ruangan }}</td>
                                </tr>
                                <tr>
                                    <th>Kategori</th>
                                    <td>{{ $katalog->kategorikatalog->judul }}</td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{!! $katalog->deskripsi !!}</td>
                                </tr>
                                <tr>
                                    <th>Harga</th>
                                    <td>Rp {{ number_format($katalog->harga, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Gambar Katalog</th>
                                    <td>
                                        @php
                                            $fileKatalog = \App\Models\FileKatalog::where('katalog_id', $katalog->id)->get();
                                        @endphp

                                        @if($fileKatalog->isNotEmpty())
                                            @foreach($fileKatalog as $fileKatalog)
                                                <img src="{{ asset('images/katalog/' . $fileKatalog->gambar) }}" alt="Gambar Katalog" class="img-fluid mb-2" width="200">
                                            @endforeach
                                        @else
                                            Tidak ada gambar
                                        @endif
                                    </td>
                                </tr>


                            </table>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('katalog.index') }}" class="btn btn-secondary">Kembali</a>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12"></div>
            </div>
        </div>
    </div>
</section>

@endsection
