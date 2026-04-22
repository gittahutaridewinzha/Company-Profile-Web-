@extends('front-end.layouts.main')

@section('content')
    <style>
        .portfolio-card {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
        }

        .portfolio-card img {
            transition: transform 0.3s ease;
        }

        .portfolio-card:hover img {
            transform: scale(1.02);
        }

        .judul-hover-wrapper {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 2;
        }

        .judul-hover {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
            padding: 10px 15px;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .info-hover {
            position: absolute;
            bottom: 50px;
            left: 0;
            right: 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.3s ease;
            color: white;
            z-index: 1;
            padding: 0 15px;
        }

        .judul-hover:hover + .info-hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .icon-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            font-size: 0.85rem;
            background: rgba(0, 0, 0, 0.5);
            padding: 10px;
            border-radius: 10px;
        }

        .icon-info div {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        /* Filter Box Style */
        .filter-box {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 40px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        }

        .filter-box select,
        .filter-box button {
            border-radius: 10px;
            font-size: 0.95rem;
        }

        .filter-label {
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .transparent-button {
            background-color: transparent;
            border: 2px solid #000;
            color: #000;
            font-size: 1rem;
            font-weight: lighter;
        }

        .transparent-button:hover {
            background-color: #f8f9fa;
            color: #000;
            border-color: #000;
        }
    </style>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <section class="page-title">
        <div class="auto-container">
            <h2>Portfolio</h2>
            <ul class="bread-crumb clearfix">
                <li><a href="/homepage">Home</a></li>
                <li>Pages</li>
                <li>Portfolio</li>
            </ul>
        </div>
    </section>

    <div class="container py-5">

        {{-- Filter --}}
        <form method="GET" class="row g-3 filter-box">
            <div class="col-md-4">
                <label class="filter-label">Jenis Hunian</label>
                <select name="jenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenisHunians as $jenis)
                        <option value="{{ $jenis->id }}" {{ request('jenis') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="filter-label">Nama Ruangan</label>
                <select name="ruangan" class="form-select">
                    <option value="">Semua Ruangan</option>
                    @foreach ($ruangans as $ruangan)
                        <option value="{{ $ruangan->id }}" {{ request('ruangan') == $ruangan->id ? 'selected' : '' }}>
                            {{ $ruangan->ruangan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn transparent-button w-100">Cari Hunian</button>
            </div>
        </form>

        {{-- Portfolio Grid --}}
        <div class="row">
            @foreach ($portfolios as $portfolio)
                <div class="col-md-4 mb-4">
                    <div class="portfolio-card shadow-sm border">
                        <div class="position-relative">
                            <a href="{{ route('pageportofolio.show', $portfolio->slug) }}">
                                <img src="{{ asset('images/portfolio/' . $portfolio->thumbnail) }}"
                                     alt="{{ $portfolio->judul }}"
                                     class="w-100" style="height: 180px; object-fit: cover;">
                            </a>

                            {{-- Judul --}}
                            <div class="judul-hover-wrapper">
                                <div class="judul-hover">{{ $portfolio->judul }}</div>
                                {{-- Hover detail hanya saat hover di judul --}}
                                <div class="info-hover">
                                    <div class="icon-info">
                                        <div><i class="fa fa-home"></i> {{ $portfolio->jenishunian->name }}</div>
                                        <div><i class="fa fa-door-open"></i> {{ $portfolio->ruangans->count() }} Ruangan</div>
                                        <div><i class="fa fa-money-bill"></i> IDR {{ number_format($portfolio->total_harga, 0, ',', '.') }}</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
