@extends('front-end.layouts.main')

@section('content')
<section class="page-title">
    <div class="auto-container">
        <h2>Katalog</h2>
        <ul class="bread-crumb clearfix">
            <li><a href="/homepage">Home</a></li>
            <li>Pages</li>
            <li>Katalog</li>
        </ul>
    </div>
</section>

<div class="container py-5">
    <h2 class="fw-bold">Katalog</h2>
    <p class="text-muted">Pilih style favorit kamu dan mulai proyek bersama kami</p>

    {{-- Filter Ruangan --}}
    <form method="GET" action="{{ route('page-katalog.index') }}">
        <h6 class="fw-bold mb-2">Ruangan</h6>
        <div class="d-flex flex-wrap gap-2 mb-4">
            <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill {{ request('ruangan_id') == null ? 'active' : '' }}">
                Semua Ruangan
            </button>
            @foreach ($ruanganList as $ruangan)
                <button type="submit" name="ruangan_id" value="{{ $ruangan->id }}" class="btn btn-outline-success btn-sm rounded-pill {{ request('ruangan_id') == $ruangan->id ? 'active' : '' }}">
                    {{ $ruangan->ruangan }}
                </button>
            @endforeach

            @if(request()->has('jenis_hunian_id'))
                <input type="hidden" name="jenis_hunian_id" value="{{ request('jenis_hunian_id') }}">
            @endif
        </div>
    </form>

    <div class="row">
        <div class="col-md-3">
            {{-- Sidebar Filter --}}
            <form method="GET" action="{{ route('page-katalog.index') }}">
                <div class="mb-4">
                    <input type="text" class="form-control" placeholder="Search" name="search" value="{{ request('search') }}">
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold">Jenis Hunian</h6>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jenis_hunian_id" value="" id="hunian_all" onchange="this.form.submit()" {{ request('jenis_hunian_id') == '' ? 'checked' : '' }}>
                        <label class="form-check-label" for="hunian_all">Semua Jenis Hunian</label>
                    </div>

                    @foreach ($jenisHunianList as $jenis)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis_hunian_id" value="{{ $jenis->id }}" id="hunian{{ $jenis->id }}" onchange="this.form.submit()" {{ request('jenis_hunian_id') == $jenis->id ? 'checked' : '' }}>
                            <label class="form-check-label" for="hunian{{ $jenis->id }}">{{ $jenis->name }}</label>
                        </div>
                    @endforeach

                    @if(request()->has('ruangan_id'))
                        <input type="hidden" name="ruangan_id" value="{{ request('ruangan_id') }}">
                    @endif
                </div>
            </form>
        </div>

        <div class="col-md-9">
            <div class="row" id="katalog-container">
                @foreach ($katalog as $item)
                <div class="col-sm-4 col-md-4 mb-4 d-flex katalog-item">
                    <div class="card shadow-sm border-0">
                        @php
                            $fileKatalog = \App\Models\FileKatalog::where('katalog_id', $item->id)->first();
                        @endphp
                        <img src="{{ asset('images/katalog/' . ($fileKatalog->gambar ?? 'default.jpg')) }}" class="card-img-top" alt="{{ $item->judul }}">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('page-katalog.show', $item->slug) }}" class="text-decoration-none text-dark">
                                    {{ $item->judul }}
                                </a>
                            </h5>
                            <p class="card-text text-truncate" style="max-width: 100%">
                                Style {{ $item->judul }} merupakan bagian dari style {{ strtolower($item->kategorikatalog->judul ?? '') }}...
                            </p>
                            <div class="mb-2">
                                <span class="badge rounded-pill bg-light text-success border border-success">{{ $item->kategorikatalog->judul ?? '' }}</span>
                                <span class="badge rounded-pill bg-light text-success border border-success">{{ $item->jenishunian->name ?? '' }}</span>
                                <span class="badge rounded-pill bg-light text-success border border-success">{{ $item->ruangan->ruangan ?? '' }}</span>
                            </div>
                            <div class="fw-bold fs-6 text-success mb-2">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </div>
                            <div class="text-muted">Tidak ada package lainnya</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- CSS Transisi --}}
<style>
    .katalog-item {
        opacity: 1;
        transform: translateY(0);
        transition: all 0.4s ease-in-out;
    }

    .katalog-item.fade-out {
        opacity: 0;
        transform: translateY(20px);
        pointer-events: none;
    }
</style>

{{-- Script Animasi --}}
<script>
    const filterButtons = document.querySelectorAll('.filter-btn');
    const filterInput = document.getElementById('filterRuanganInput');

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            const ruanganId = this.getAttribute('data-ruangan');
            filterInput.value = ruanganId;

            const container = document.getElementById('katalog-container');
            const items = container.querySelectorAll('.katalog-item');

            // Fade out semua item dulu
            items.forEach(item => {
                item.classList.add('fade-out');
            });

            // Setelah animasi selesai, submit
            setTimeout(() => {
                this.closest('form').submit();
            }, 300);
        });
    });
</script>

@endsection
