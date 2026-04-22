@extends('back-end.layouts.main')

@section('content')
    <section class="main_content dashboard_part large_header_bg">
        <div class="container-fluid p-0">
            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="main_content_iner">

                {{-- Tabel Daftar Revisi --}}
                <div class="card">
                    <div class="card-header">
                        <h5>Daftar Revisi untuk Proyek: {{ $project->nama_project }}</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                    <th>Upload File</th>
                                    <th>File Revisi</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($revisis as $revisi)
                                    <tr>
                                        <td>{{ $revisi->judul }}</td>
                                        <td>{!! $revisi->deskripsi !!}</td>
                                        <td>{{ ucfirst($revisi->status) }}</td>
                                        <td>
                                            {{-- Form Upload per revisi --}}
                                            <form action="{{ route('revisi.upload.store', ['revisi_id' => $revisi->id]) }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="d-flex mb-2">
                                                    <input type="file" name="file_revisi"
                                                        class="form-control form-control-sm" required>
                                                    <button type="submit" class="btn btn-sm btn-primary ms-2">
                                                        <i class="bi bi-upload"></i> Upload
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td>
                                            {{-- Tampilkan file revisi jika sudah ada --}}
                                            @if ($revisi->fileRevisi->isNotEmpty())
                                                <!-- Cek jika ada file revisi -->
                                                @foreach ($revisi->fileRevisi as $file)
                                                    <a href="{{ asset('assets/revisi/' . $file->file) }}" target="_blank"
                                                        class="btn btn-sm btn-success mb-4">
                                                        <i class="bi bi-file-earmark-arrow-down"></i> Lihat File
                                                    </a><br>
                                                @endforeach
                                            @else
                                                Belum ada file
                                            @endif
                                        </td>
                                        <td>{{ $revisi->created_at->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
