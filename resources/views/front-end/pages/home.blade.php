@extends('front-end.layouts.main')

@section('content')
    <!-- Main Section -->
    <section class="main-slider">
        <div class="main-slider-carousel owl-carousel owl-theme">

            <!-- Slide One -->
            <div class="slide">
                <!-- Ct Dot Animated -->
                <div class="ct-dot-animated">
                    <div class="ct-dot-container">
                        <div class="ct-dot-item">
                            <span></span>
                        </div>
                        <div class="ct-dot-item">
                            <span></span>
                        </div>
                        <div class="ct-dot-item">
                            <span></span>
                        </div>
                    </div>
                </div>
                <!-- End Ct Dot Animated -->
                <div class="image-layer" style="background-image: url(images/main-slider/image-1.jpg)"></div>
                <div class="auto-container">

                    <!-- Content Column -->
                    <div class="content-box">
                        <div class="box-inner">
                            <div class="vector-icon" style="background-image: url(images/main-slider/vector-1.png)"></div>
                            <div class="vector-icon-two" style="background-image: url(images/main-slider/vector-2.png)">
                            </div>
                            <div class="vector-icon-three" style="background-image: url(images/main-slider/vector-3.png)">
                            </div>

                            <h1>Temukan Interior<br>Hunian Idaman Anda</h1>

                            <p>Eksplor inspirasi hunian dengan desain interior sesuai kebutuhanmu dan wujudkan bersama Hyde
                                Living</p>

                            <form action="{{ route('pageportofolio.index') }}" method="GET"
                                style="margin-top: 30px; display: flex; align-items: center; background: #fff; border-radius: 12px; padding: 10px 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); gap: 20px; width: fit-content;">

                                <!-- Dropdown Hunian -->
                                <div class="dropdown">
                                    <input type="hidden" name="jenis" id="jenisHunianInput">
                                    <button type="button" class="dropdown-toggle">
                                        <i class="bi bi-building"></i> <span id="dropdownLabel">Pilih Hunian</span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        @foreach ($jenisHunians as $jenis)
                                            <li>
                                                <a class="dropdown-item" href="#" data-id="{{ $jenis->id }}"
                                                    data-name="{{ $jenis->name }}">
                                                    {{ $jenis->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <!-- Tombol Cari -->
                                <button type="submit" class="shop-now"
                                    style="background-color: #6B7A44; color: #fff; padding: 10px 40px; border-radius: 8px; font-weight: 600; border: none;">
                                    Cari Inspirasi
                                </button>
                            </form>

                            <!-- JavaScript -->
                            <script>
                                // Fungsi untuk memilih jenis hunian
                                function pilihHunian(id, name) {
                                    // Set nilai input hidden dengan ID jenis hunian
                                    document.getElementById('jenisHunianInput').value = id;
                                    // Update label dropdown dengan nama hunian yang dipilih
                                    document.getElementById('dropdownLabel').innerText = name;
                                }

                                // Dropdown toggle (buka/tutup dropdown)
                                const dropdownButton = document.querySelector('.dropdown-toggle');
                                const dropdownMenu = document.querySelector('.dropdown-menu');

                                // Menangani klik pada tombol dropdown
                                dropdownButton.addEventListener('click', function() {
                                    dropdownMenu.classList.toggle('show');
                                });

                                // Menutup dropdown jika klik di luar area dropdown
                                window.addEventListener('click', function(event) {
                                    if (!event.target.closest('.dropdown')) {
                                        dropdownMenu.classList.remove('show');
                                    }
                                });

                                // Menangani klik pada item dropdown
                                const dropdownItems = document.querySelectorAll('.dropdown-item');
                                dropdownItems.forEach(item => {
                                    item.addEventListener('click', function(event) {
                                        event.preventDefault(); // Mencegah link default
                                        const id = this.getAttribute('data-id');
                                        const name = this.getAttribute('data-name');

                                        // Panggil fungsi untuk memilih hunian
                                        pilihHunian(id, name);

                                        // Menutup dropdown setelah memilih
                                        dropdownMenu.classList.remove('show');

                                        // Men-submit form secara otomatis setelah memilih item
                                        document.querySelector('form').submit();
                                    });
                                });
                            </script>






                        </div>
                    </div>




                </div>
            </div>

        </div>

        <script>
            function pilihHunian(id, name) {
                document.getElementById('jenisHunianInput').value = id;
                document.getElementById('dropdownLabel').textContent = name;
            }
        </script>


        <!-- Hover Box -->
        <div class="hover-box">
            <div class="dott"></div>
            <div class="hover-content">
                <div class="rating">
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="light fa fa-star"></span>
                    <span class="light fa fa-star"></span>
                </div>
                <div class="hover-title">Pot Plastics Color</div>
                <div class="hover-price">$28.52 - <span>$30.00</span></div>
            </div>
        </div>
        <!-- End Hover Box -->

        <!-- Hover Box -->
        <div class="hover-box style-two">
            <div class="dott"></div>
            <div class="hover-content">
                <div class="rating">
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                    <span class="light fa fa-star"></span>
                    <span class="light fa fa-star"></span>
                </div>
                <div class="hover-title">Pot Plastics Color</div>
                <div class="hover-price">$28.52 - <span>$30.00</span></div>
            </div>
        </div>
        <!-- End Hover Box -->

    </section>
    <!-- End Main Section -->

    <!-- Featured Section -->
    <section class="featured-section">
        <div class="vector-layer" style="background-image: url(images/icons/vector-1.png)"></div>
        <div class="vector-layer-two" style="background-image: url(images/icons/feature.png)"></div>
        <div class="auto-container">
            <div class="inner-container">
                <div class="row clearfix">

                    <!-- Feature Block 1 -->
                    @foreach ($whychooseusList as $item)
                        <div class="feature-block col-xl-4 col-lg-6 col-md-6 col-sm-12">
                            <div class="inner-box">
                                <div class="content text-center">
                                    <div class="icon mb-3">
                                        <img src="{{ asset('images/whychooseus/' . $item->gambar) }}" alt="Icon"
                                            width="60" height="60">
                                    </div>
                                    <div class="number mb-2" style="font-size: 2rem; color: #6B7A44;">
                                        <i class="bi bi-graph-up-arrow"></i> {{-- Ganti ikon sesuai kebutuhan --}}
                                    </div>
                                    <div class="text">{{ $item->text }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                </div>
            </div>
        </div>
    </section>


    <!-- About Section -->
    <section class="about-section">
        <div class="auto-container">
            <div class="row clearfix">

                <!-- Image Column -->
                <div class="image-column col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <div class="image">
                            <img src="{{ asset('images/about/' . ($about->gambar ?? 'default.jpg')) }}" alt="" />

                            <!-- Email Box -->
                            <div class="years-box">
                                <span>20+</span> Years Of Experience
                            </div>
                            <!-- End Email Box -->

                            <!-- Experiance Box -->
                            <div class="experiance">
                                <div class="counter"><span class="odometer" data-count="25"></span> +</div>
                                <span class="years">years of <br> experince</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- content Column -->
                <div class="content-column col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <h2>{{ $about->judul }}</h2>
                        <div class="text">{!! $about->thumbnail !!}</div>
                        <a href="/customer" class="shop-now"
                            style="background-color: #6B7A44; color: #fff; padding: 10px 40px; border-radius: 8px; font-weight: 600; text-decoration: none;" target="_blank">
                            Konsultasi Sekarang
                        </a>
                    </div>
                </div>


            </div>
        </div>
    </section>
    <!-- End About Section -->


    <section class="products-section-two">
        <div class="auto-container">
            <!-- Sec Title -->
            <div class="sec-title centered">
                <h4><span>Our Project</span></h4>
            </div>
            <div class="inner-container">
                <div class="row clearfix">

                    @php $no = 1; @endphp
                    @foreach ($portfolios as $item)
                        <div class="product-block-four col-lg-3 col-md-6 col-sm-6">
                            <div class="inner-box d-flex justify-content-between align-items-center flex-wrap">
                                <div class="image">
                                    <span class="number">{{ sprintf('%02d', $no++) }}</span>
                                    <img src="{{ asset('images/portfolio/' . $item->thumbnail) }}"
                                        alt="{{ $item->judul }}" />
                                </div>
                                <div class="content">
                                    <h6><a href="{{ route('pageportofolio.show', $item->slug) }}">{{ $item->judul }}</a>
                                    </h6>
                                    <div class="total-products">IDR {{ number_format($item->total_harga, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>


    <section class="comparison-section">
        <h2>Magic Does Exist in Hyde Living</h2>
        <p>Wujudkan interior impian kamu bersama kami!<br>
            Dengan hasil render dan realita yang melebihi ekspektasi.</p>

        <div class="img-comp-container">
            <div class="img-comp-img">
                <img src="{{ asset('images/comparison/' . $comparison->reality) }}" alt="Reality">

            </div>
            <div class="img-comp-img img-comp-overlay">
                <img src="{{ asset('images/comparison/' . $comparison->render) }}" alt="Render">

            </div>
            <div class="img-comp-slider"></div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="testimonial-section">
        <h2>What Our Client Say</h2>
        <div class="pattern-layer" style="background-image: url(images/background/pattern-3.png)"></div>
        <div class="auto-container">
            <div class="inner-container">
                <div class="pattern-layer-two" style="background-image: url(images/background/pattern-4.png)"></div>
                <div class="vector-layer" style="background-image: url(images/background/pattern-2.png)"></div>
                <div class="single-item-carousel owl-carousel owl-theme">

                    <!-- Testimonial Block -->
                    @foreach ($testimoni as $item)
                        <div class="testimonial-block">
                            <div class="inner-box">
                                <div class="row clearfix">
                                    <!-- Image Column -->
                                    <div class="image-column col-lg-4 col-md-12 col-sm-12">
                                        <div class="inner-column">
                                            <div class="arrow-layer"
                                                style="background-image: url(images/icons/arrow-2.png)">
                                            </div>
                                            <div class="image">
                                                <img src="{{ asset('images/testimoni/' . ($item->photo ?? 'default.jpg')) }}"
                                                    alt="" />
                                                <!-- Social Box -->
                                                <ul class="social-box">
                                                    <li><a href="https://www.facebook.com/" class="fa fa-facebook-f"></a>
                                                    </li>
                                                    <li><a href="https://www.twitter.com/" class="fa fa-twitter"></a></li>
                                                    <li><a href="https://dribbble.com/" class="fa fa-dribbble"></a></li>
                                                    <li><a href="https://www.linkedin.com/" class="fa fa-linkedin"></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Content Column -->
                                    <div class="content-column col-lg-8 col-md-12 col-sm-12">
                                        <div class="inner-column">
                                            <div class="rating">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <span
                                                        class="fa fa-star {{ $i <= $item->rating ? '' : 'text-muted' }}"></span>
                                                @endfor
                                            </div>
                                            <div class="text">
                                                {{ $item->komentar }}
                                            </div>
                                            <div class="designation mb-4"><span>{{ $item->nama }}</span></div>
                                            <div class="quote-icon flaticon-quote"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach



                </div>
            </div>
        </div>
    </section>
    <!-- End Testimonial Section -->

    <section class="blog-section">
        <div class="container">
            <h2 class="section-title">Latest Blog Posts</h2>

            <div class="blog-grid">
                @foreach ($blogs as $blog)
                    <div class="blog-item">
                        <div class="blog-image">
                            <img src="{{ asset('images/blog/' . ($blog->gambar ?? 'default.jpg')) }}"
                                alt="{{ $blog->judul }}">
                            <span class="blog-date">
                                {{ \Carbon\Carbon::parse($blog->tanggal_terbit)->format('M d') }}
                            </span>
                        </div>
                        <div class="blog-title">{{ $blog->judul }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
