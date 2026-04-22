@extends('front-end.layouts.main')

@section('content')
<section class="page-title">
    <div class="auto-container">
        <h2>Detail Katalog</h2>
        <ul class="bread-crumb clearfix">
            <li><a href="/page-katalog">Katalog</a></li>
            <li>Pages</li>
            <li>Detail Katalog</li>
        </ul>
    </div>
</section>
<div class="container py-5">

    <div class="row align-items-start">
        {{-- Bagian Gambar Utama --}}
        <div class="col-md-7">
            <div class="text-center">
                <img id="mainImage"
                     src="{{ asset('images/katalog/' . ($fileKatalogUtama->gambar ?? 'default.jpg')) }}"
                     alt="{{ $katalog->judul }}"
                     style="max-width: 100%; height: auto; border-radius: 8px;">
            </div>



            {{-- Thumbnail Slider --}}
            <div class="d-flex gap-3 mt-3">
                @foreach ($fileKatalogList as $file)
                    <img src="{{ asset('images/katalog/' . $file->gambar) }}" class="img-thumbnail thumb-img" alt="thumb" style="width: 100px; height: 70px; object-fit: cover; cursor: pointer;" onclick="changeImage(this)">
                @endforeach
            </div>
        </div>

        {{-- Bagian Deskripsi --}}
        <div class="col-md-5">
            <h3 class="fw-bold">{{ $katalog->judul }}</h3>

            {{-- Tags --}}
            <div class="mb-3">
                <span class="badge rounded-pill bg-light text-success border border-success">{{ $katalog->kategorikatalog->judul ?? '' }}</span>
                <span class="badge rounded-pill bg-light text-success border border-success">Deluxe</span>
                <span class="badge rounded-pill bg-light text-success border border-success">
                    <i class="bi bi-house-door-fill"></i> {{ $katalog->jenishunian->name ?? '' }}
                </span>
            </div>

            {{-- Deskripsi --}}
            <p class="text-muted">
                {!! $katalog->deskripsi !!}
            </p>

            {{-- Harga --}}
            <div class="mb-3">
                <small class="text-muted">Harga Terbaik</small>
                <div class="fs-3 fw-bold text-success">
                    Rp {{ number_format($katalog->harga, 0, ',', '.') }}
                </div>
            </div>

            {{-- xTombol WhatsApp --}}
            <a href="https://wa.me/6289524627545?text=Halo%20saya%20tertarik%20dengan%20style%20{{ $katalog->judul }}" target="_blank" class="btn btn-success px-4 py-2">
                <i class="bi bi-whatsapp me-2"></i> Tanyakan Style Ini
            </a>

            {{-- Section Cek Budget --}}
            <div class="mt-4 p-3 border rounded bg-light-subtle">
                <p class="mb-2">
                    Lihat variasi room budget lainnya dengan spec dan budget yang mungkin sesuai dengan kebutuhan Anda
                </p>
                <a href="{{ route('page-katalog.index') }}" class="btn btn-outline-success w-100">
                    Cek Room Budget Lainnya
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Script untuk Ganti Gambar --}}
<script>
    function changeImage(element) {
        const mainImage = document.getElementById('mainImage');
        mainImage.src = element.src;
    }
</script>
@endsection
