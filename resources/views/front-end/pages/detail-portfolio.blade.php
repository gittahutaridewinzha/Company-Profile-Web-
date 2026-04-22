@extends('front-end.layouts.main')

@section('content')
    <style>
        /* Style for the Portfolio Header and other sections */
        /* Same as your provided CSS */
        .portfolio-header {
            display: flex;
            height: 100vh;
            background: #000;
            color: #fff;
            position: relative;
        }

        .portfolio-text-overlay {
            position: absolute;
            z-index: 2;
            width: 50%;
            height: 100%;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(6px);
        }

        .portfolio-text-overlay a {
            color: #087a2c;
            font-weight: bold;
            font-size: 17px;
        }

        .portfolio-text-overlay h1 {
            font-size: 64px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .portfolio-subinfo {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .portfolio-subinfo span {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 6px 12px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .portfolio-desc {
            font-size: 16px;
            line-height: 1.6;
            color: #ddd;
            max-width: 90%;
        }

        .portfolio-image-right {
            margin-left: auto;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        .portfolio-image-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .portfolio-description {
            width: 100%;
            padding: 80px 0;
            display: flex;
            flex-direction: column;
            gap: 100px;
            background-color: transparent !important;
        }

        .room {
            display: flex;
            align-items: center;
            gap: 40px;
            width: 100%;
            padding: 0 5%;
            flex-direction: row;
            background-color: transparent !important;
        }

        .room:nth-child(even) {
            flex-direction: row-reverse;
        }

        .room img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .room-text {
            width: 50%;
        }

        .room-text h3 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #222;
        }

        .room-text p {
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 18px;
            color: #555;
        }

        .price {
            font-size: 22px;
            font-weight: 600;
            color: #5e7e3e;
            margin-bottom: 6px;
        }

        .note {
            font-size: 13px;
            color: #906262;
        }

        .note i {
            margin-left: 5px;
            font-size: 11px;
        }

        /* Pannellum 360 view */
        .pannellum-360-wrapper {
            overflow: hidden;
            height: 400px;
            width: 100%;
            position: relative;
        }

        .panorama {
            width: 100%;
            height: 100%;
        }

        @media (max-width: 991px) {
            .room {
                flex-direction: column !important;
            }

            .room img,
            .room-text {
                width: 100%;
            }

            .room-text {
                text-align: left;
            }
        }
    </style>

    <!-- Pannellum Styles and Script -->
    <link rel="stylesheet" href="https://cdn.pannellum.org/2.5/pannellum.css" />
    <script src="https://cdn.pannellum.org/2.5/pannellum.js"></script>

    <div class="portfolio-header">
        <div class="portfolio-text-overlay">
            <div style="margin-bottom: 10px; font-size: 15px;">
                <a href="/pageportofolio">Portfolio</a> > <strong>Portfolio Details</strong>
            </div>

            <div class="portfolio-subinfo">
                <span><i class="fas fa-home"></i> {{ $portfolio->jenishunian->name }}</span>
                <span><i class="fas fa-door-open"></i> {{ count($portfolio->ruangans) }} Ruangan</span>
                <span><i class="fas fa-money-bill"></i> IDR {{ number_format($portfolio->total_harga, 0, ',', '.') }}</span>
            </div>

            <h1>{{ $portfolio->judul }}</h1>
            <div class="portfolio-desc">{!! Str::limit(strip_tags($portfolio->deskripsi), 200) !!}</div>
        </div>

        <div class="portfolio-image-right">
            @if ($portfolio->thumbnail)
                <img src="{{ asset('images/portfolio/' . $portfolio->thumbnail) }}" alt="Portfolio Image">
            @else
                <img src="image-url.jpg" alt="No Image Available">
            @endif
        </div>
    </div>

    <div class="portfolio-description">
        @foreach ($portfolio->ruangans as $index => $ruangan)
            <div class="room">
                <!-- Image and Button for 360° View -->
                <div class="image-wrapper" id="image-wrapper-{{ $index }}">
                    <img id="img-{{ $index }}" src="{{ asset('asset/ruangan/' . $ruangan->gambar) }}" alt="Room Image" style="width: 100%; max-height: 400px; object-fit: cover;">
                    <button
                        onclick="toggleView({{ $index }})"
                        id="btn-{{ $index }}"
                        data-gambar="{{ asset('asset/ruangan/' . $ruangan->gambar) }}"
                        data-cat="{{ $ruangan->cat }}"
                        data-furniture="{{ $ruangan->furniture }}"
                        style="margin-top: 10px;">
                        Lihat 360°
                    </button>
                </div>

                <!-- Pannellum Viewer for 360° -->
                <div id="viewer-{{ $index }}" class="pannellum-360-wrapper" style="display: none;">
                    <div id="panorama-{{ $index }}" class="panorama"></div>
                </div>

                <!-- Room Description -->
                <div class="room-text">
                    <h3>{{ $ruangan->ruangan->ruangan }}</h3>
                    <p>{!! $ruangan->deskripsi !!}</p>
                    <div class="price">IDR {{ number_format($ruangan->harga, 0, ',', '.') }}</div>
                    <div class="note">*Harga tidak termasuk <strong>loose furniture</strong> <i class="fas fa-info-circle"></i></div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        function toggleView(index) {
            const viewerElement = document.getElementById(`viewer-${index}`);
            const imageWrapper = document.getElementById(`image-wrapper-${index}`);
            const button = document.getElementById(`btn-${index}`);

            const gambar = button.getAttribute('data-gambar');
            const cat = button.getAttribute('data-cat');
            const furniture = button.getAttribute('data-furniture');

            if (viewerElement.style.display === 'none') {
                viewerElement.style.display = 'block';
                imageWrapper.style.display = 'none';
                button.innerText = 'Lihat Gambar Biasa';

                pannellum.viewer(`panorama-${index}`, {
                    "type": "equirectangular",
                    "panorama": gambar,
                    "autoLoad": true,
                    "hotSpots": [
                        {
                            "pitch": 10,
                            "yaw": 50,
                            "type": "info",
                            "text": "Jenis Cat: " + cat
                        },
                        {
                            "pitch": -10,
                            "yaw": -100,
                            "type": "info",
                            "text": "Merk Furniture: " + furniture
                        }
                    ]
                });
            } else {
                viewerElement.style.display = 'none';
                imageWrapper.style.display = 'block';
                button.innerText = 'Lihat 360°';
            }
        }
    </script>
@endsection
