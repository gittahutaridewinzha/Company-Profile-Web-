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
                                        <h3 class="m-0">Detail Portfolio</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="white_card_body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Jenis Hunian</th>
                                        <td>{{ $portfolio->jenishunian->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nama</th>
                                        <td>{{ $portfolio->judul }}</td>
                                    </tr>
                                    <tr>
                                        <th>Deskripsi</th>
                                        <td>{!! $portfolio->deskripsi !!}</td>
                                    </tr>
                                    <tr>
                                        <th>Thumbnail</th>
                                        <td>
                                            @if ($portfolio->thumbnail)
                                                <img src="{{ asset('images/portfolio/' . $portfolio->thumbnail) }}"
                                                    alt="Gambar portfolio" class="img-fluid mb-2" width="200">
                                            @else
                                                Tidak ada gambar
                                            @endif

                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Total Harga</th>
                                        <td>{{ $portfolio->total_harga }}</td>
                                    </tr>
                                    <tr>
                                        <th>Lokasi</th>
                                        <td>
                                            @if ($portfolio->lokasi)
                                                <a href="{{ $portfolio->lokasi }}" target="_blank">Lihat Lokasi</a>
                                            @else
                                                Tidak tersedia
                                            @endif
                                        </td>
                                    </tr>

                                </table>


                                {{-- Bagian Portofolio Ruangan --}}
                                <h5 class="mt-5">Detail Ruangan pada Portfolio Ini</h5>
                                <table class="table table-bordered mt-3">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Ruangan</th>
                                            <th>Gambar</th>
                                            <th>Deskripsi</th>
                                            <th>Harga</th>
                                            <th>Cat</th>
                                            <th>Furniture</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($portfolio->ruangans as $ruangan)
                                            <tr>
                                                <td>{{ $ruangan->ruangan->ruangan }}</td>
                                                <td>
                                                    <img src="{{ asset('asset/ruangan/' . $ruangan->gambar) }}"
                                                        alt="Gambar Ruangan" width="150" class="img-thumbnail">
                                                </td>
                                                <td>
                                                    <span data-bs-toggle="tooltip" title="{{ $ruangan->deskripsi }}">
                                                        {!! Str::limit($ruangan->deskripsi, 20) !!}
                                                    </span>
                                                </td>
                                                <td>{{ $ruangan->harga }}</td>
                                                <td>{{ $ruangan->cat }}</td>
                                                <td>{{ $ruangan->furniture }}</td>
                                                <td>
                                                    <a href="{{ route('ruangan-porto.edit', $ruangan->id) }}"
                                                        class="btn btn-sm btn-warning text-white">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <a type="button" class="btn btn-sm btn-danger text-white"
                                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                        data-id="{{ $ruangan->id }}">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty

                                            <tr>
                                                <td colspan="4" class="text-center">Tidak ada ruangan yang ditambahkan
                                                    dalam portfolio ini.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>


                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('portfolio.index') }}" class="btn btn-secondary">Kembali</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah kamu yakin ingin menghapus data ini?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus!</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var deleteModal = document.getElementById('deleteModal');
            deleteModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');
                var form = document.getElementById('deleteForm');
                form.setAttribute('action', '/ruangan-porto/' + id);
            });
        });
    </script>
@endsection
