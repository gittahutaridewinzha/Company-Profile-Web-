@extends('back-end.layouts.main')

@section('content')
    <section class="main_content dashboard_part large_header_bg">
        <div class="main_content_iner">
            <div class="container-fluid p-0">

                <h4>Komunikasi Project: {{ $project->customer->name }}</h4>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card mb-3">
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        @forelse($project->chats as $chat)
                            <div><strong>{{ ucfirst($chat->pengirim) }}:</strong> {{ $chat->pesan }}</div>
                        @empty
                            <div>Belum ada pesan.</div>
                        @endforelse
                    </div>
                </div>

                <form action="{{ route('projects.chat.send', $project->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea name="pesan" class="form-control" rows="3" placeholder="Ketik balasan..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim</button>
                </form>

            </div>
        </div>
    </section>
    @endsection
