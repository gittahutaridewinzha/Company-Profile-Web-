@extends('front-end.layouts.main')

@section('content')
    <style>
        .dashboard-header {
            padding: 60px 5%;
            background: #000;
            color: #fff;
        }

        .dashboard-header h1 {
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .dashboard-header p {
            color: #aaa;
        }

        .dashboard-container {
            padding: 60px 5%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            background-color: #f5f5f5;
        }

        .dashboard-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }

        .dashboard-card h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .progress-bar {
            height: 10px;
            background: #ddd;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background-color: #5e7e3e;
            width: 60%; /* dummy */
        }

        .chat-box, .timeline, .upload-box, .download-box {
            max-height: 200px;
            overflow-y: auto;
            font-size: 14px;
        }

        .chat-box div {
            margin-bottom: 10px;
        }

        .timeline li {
            margin-bottom: 10px;
        }

        .upload-box input[type="file"] {
            margin-top: 10px;
        }

        .download-box a {
            display: block;
            margin-bottom: 10px;
            color: #087a2c;
        }

        .chat-input {
            display: flex;
            margin-top: 20px;
        }

        .chat-input textarea {
            width: 100%;
            padding: 10px;
            margin-right: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .chat-input button {
            padding: 10px;
            background-color: #5e7e3e;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>

<div class="dashboard-header">
    <h1>Dashboard Designer</h1>
    <p>Selamat datang, ini adalah ringkasan proyek desain yang Anda kerjakan.</p>
</div>

<div class="dashboard-container">
    <!-- Progress Desain -->
    <div class="dashboard-card">
        <h3>Progress Desain</h3>
        <div class="progress-bar">
            <div class="progress-fill" style="width: {{ $project->progress ?? 0 }}%;"></div>
        </div>
        <p>{{ $project->keterangan_progress ?? 'Belum ada progress.' }}</p>
    </div>

    <!-- Revisi Terakhir -->
    <div class="dashboard-card">
        <h3>Revisi Terakhir</h3>
        @if ($project->revisiTerakhir)
            <div>
                <p><strong>Judul:</strong> {{ $project->revisiTerakhir->judul }}</p>
                <p><strong>Status:</strong> {{ $project->revisiTerakhir->status }}</p>
                <p><strong>Tanggal:</strong> {{ $project->revisiTerakhir->created_at->format('d F Y') }}</p>
            </div>
        @else
            <p>Belum ada revisi.</p>
        @endif

        <!-- Form untuk Menambahkan Revisi -->
        <form action="" method="POST">
            @csrf
            <label for="judul_revisi">Judul Revisi:</label>
            <input type="text" id="judul_revisi" name="judul_revisi" class="form-control" required>
            <label for="deskripsi_revisi">Deskripsi Revisi:</label>
            <textarea id="deskripsi_revisi" name="deskripsi_revisi" rows="4" class="form-control" required></textarea>
            <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Tambah Revisi</button>
        </form>
    </div>

    <!-- Komunikasi -->
    <div class="dashboard-card">
        <h3>Komunikasi dengan Klien</h3>
        <div class="chat-box">
            @forelse ($project->chats as $chat)
                <div><strong>{{ ucfirst($chat->pengirim) }}:</strong> {{ $chat->pesan }}</div>
            @empty
                <div>Belum ada pesan.</div>
            @endforelse
        </div>

        <!-- Form untuk Mengirim Pesan -->
        <div class="chat-input">
            <form action="" method="POST">
                @csrf
                <textarea name="pesan" placeholder="Ketik pesan Anda..." required></textarea>
                <button type="submit">Kirim</button>
            </form>
        </div>
    </div>

    <!-- Timeline -->
    <div class="dashboard-card">
        <h3>Timeline Proyek</h3>
        <ul class="timeline">
            @forelse ($project->timelines as $item)
                <li>
                    <input type="checkbox" {{ $item->status == 'Selesai' ? 'checked' : '' }} disabled> 
                    {{ $item->tanggal->format('d M') }}: {{ $item->kegiatan }}
                </li>
            @empty
                <li>Belum ada kegiatan.</li>
            @endforelse
        </ul>
    </div>

    <!-- Upload Referensi -->
    <div class="dashboard-card">
        <h3>Upload Referensi</h3>
        <div class="upload-box">
            <form action="" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="referensi" required>
                <button type="submit" style="margin-top: 10px;">Upload</button>
            </form>
        </div>
    </div>

    <!-- Dokumen -->
    <div class="dashboard-card">
        <h3>Download Dokumen</h3>
        <div class="download-box">
            @forelse ($project->dokumen as $file)
                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">📄 {{ $file->nama }}</a>
            @empty
                <p>Tidak ada dokumen.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
