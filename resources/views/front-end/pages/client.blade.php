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
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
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
            width: 0%;
            /* Initial width set to 0% */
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
            gap: 10px;
        }

        .chat-input textarea {
            width: 100%;
            padding: 10px;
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

        /* Floating chat icon */
        #chat-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #5e7e3e;
            color: white;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            z-index: 999;
        }

        /* Bubble chat */
        #chat-bubble {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 320px;
            max-height: 400px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            padding: 16px;
            display: none;
            flex-direction: column;
            z-index: 998;
        }

        .chat-box {
            max-height: 200px;
            overflow-y: auto;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .chat-box div {
            margin-bottom: 10px;
        }

        @media (max-width: 400px) {
            #chat-bubble {
                width: 90%;
                right: 5%;
            }
        }
    </style>

    <div class="dashboard-header">
        <h1>Dashboard Klien</h1>
        <p>Selamat datang, ini adalah ringkasan proyek desain rumah Anda.</p>
    </div>

    <div class="dashboard-container">
        <!-- Progress Desain -->
        <div class="dashboard-card">
            <h3>Progress Proyek</h3>
            <div class="progress-bar">
                <div class="progress-fill" style="width: 0%;"></div>
            </div>
        </div>

        <script>
            // Data status timeline yang diambil dari controller atau ditampilkan langsung di Blade
            const timelines = @json($project->timelinesProjects);

            // Hitung jumlah status yang selesai (misalnya 'selesai' atau status lain yang relevan)
            const completed = timelines.filter(item => item.status === 'Completed').length;
            const total = timelines.length;

            // Hitung progress
            const progress = total > 0 ? (completed / total) * 100 : 0;

            // Update progress bar
            document.querySelector('.progress-fill').style.width = progress + '%';
        </script>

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
        </div>

        <!-- Timeline -->
        <div class="dashboard-card">
            <h3>Timeline Proyek</h3>
            <ul class="timeline">
                @forelse ($project->timelinesProjects as $item)
                    <li>
                        <strong>Kegiatan:</strong> {{ $item->timeline->timeline ?? 'Tidak ada kegiatan' }} <br>
                        <strong>Status:</strong> {{ $item->status }} <br>
                    </li>
                @empty
                    <li>Belum ada kegiatan untuk proyek ini.</li>
                @endforelse
            </ul>
        </div>

        <!-- Upload Referensi -->
        <div class="dashboard-card">
            <h3>Upload Referensi</h3>
            <div class="upload-box">
                <form action="{{ route('referensi.upload', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="referensi" required>
                    <button type="submit" style="margin-top: 10px;">Upload</button>
                </form>
            </div>
        </div>

        <!-- Tampilkan Dokumen yang Telah Di-upload -->
        <div class="dashboard-card">
            <h3>Dokumen Referensi</h3>
            <div class="download-box">
                @forelse ($project->fileReferensi as $file)
                    <a href="{{ asset('assets/referensi/' . $file->file) }}" target="_blank">
                        📄 {{ $file->file }}
                    </a><br>
                @empty
                    <p>Tidak ada dokumen referensi yang di-upload.</p>
                @endforelse
            </div>
        </div>


        <!-- Dokumen -->

        <div class="dashboard-card">
            <h3>Download Dokumen</h3>
            <div class="download-box">
                @forelse ($revisis as $revisi)
                    @foreach ($revisi->fileRevisi as $file)
                        <a href="{{ asset('assets/revisi/' . $file->file) }}" target="_blank">
                            📄 {{ $revisi->judul }} - {{ $file->file }}
                        </a><br>
                    @endforeach
                @empty
                    <p>Tidak ada dokumen.</p>
                @endforelse
            </div>
        </div>


    </div>

    <!-- Floating Chat Icon -->
    <div id="chat-toggle" onclick="toggleChat()">💬</div>

    <!-- Chat Bubble -->
    <div id="chat-bubble" style="display: none;">
        <h4 style="margin-bottom: 10px;">Komunikasi dengan Designer</h4>
        <div class="chat-box" id="chat-box" style="max-height: 300px; overflow-y: auto;">
            @forelse ($project->chats as $chat)
                <div><strong>{{ ucfirst($chat->pengirim) }}:</strong> {{ $chat->pesan }}</div>
            @empty
                <div>Belum ada pesan.</div>
            @endforelse
        </div>

        <form class="chat-input" id="chat-form" action="{{ route('chat.send', $project->id) }}" method="POST">
            @csrf
            <textarea name="pesan" id="chat-message" placeholder="Ketik pesan Anda..." required></textarea>
            <button type="submit">Kirim</button>
        </form>
    </div>


    <script>
        function toggleChat() {
            const bubble = document.getElementById('chat-bubble');
            bubble.style.display = (bubble.style.display === 'none' || bubble.style.display === '') ? 'flex' : 'none';
        }

        document.addEventListener('DOMContentLoaded', function () {
            const chatForm = document.getElementById('chat-form');
            const chatBox = document.getElementById('chat-box');
            const chatMessage = document.getElementById('chat-message');

            // Auto-scroll ke bawah saat pertama kali
            chatBox.scrollTop = chatBox.scrollHeight;

            chatForm.addEventListener('submit', function (e) {
                e.preventDefault(); // Stop form dari reload halaman

                const formData = new FormData(chatForm);

                fetch(chatForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest', // penting untuk deteksi AJAX di server
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // penting untuk keamanan
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Tambahkan pesan baru ke chatBox
                        const newMessage = document.createElement('div');
                        newMessage.innerHTML = `<strong>${data.pengirim}:</strong> ${data.pesan}`;
                        chatBox.appendChild(newMessage);

                        // Kosongkan textarea
                        chatMessage.value = '';

                        // Scroll otomatis ke bawah
                        chatBox.scrollTop = chatBox.scrollHeight;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            });
        });
    </script>


@endsection
