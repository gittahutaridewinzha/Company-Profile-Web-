@extends('front-end.layouts.main')

@section('content')
    <!-- Page Title -->
    <section class="page-title">
        <div class="auto-container">
            <h2>Blog Page</h2>
            <ul class="bread-crumb clearfix">
                <li><a href="/homepage">Home</a></li>
                <li>Pages</li>
                <li>Blog</li>
            </ul>
        </div>
    </section>

    <!-- Sidebar Page Container -->
    <div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row clearfix">

                <!-- Content Side -->
                <div class="content-side col-xl-9 col-lg-8 col-md-12 col-sm-12 right-sidebar">
                    <div class="row">
                        @foreach ($blogs as $blog)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="news-block-three h-100">
                                    <div class="inner-box">
                                        <div class="image position-relative" style="overflow: hidden; border-radius: 8px;">
                                            <a href="{{ route('blog.show', $blog->slug) }}">
                                                <img src="{{ asset('images/blog/' . $blog->gambar) }}"
                                                    alt="{{ $blog->judul }}"
                                                    style="width: 100%; height: 300px; object-fit: cover;">
                                            </a>
                                            <div class="post-date position-absolute top-0 start-0 m-2 px-2 py-1 bg-white text-dark rounded shadow-sm"
                                                style="font-size: 15px;">
                                                {{ \Carbon\Carbon::parse($blog->tanggal_terbit)->format('d M') }}
                                            </div>
                                        </div>
                                        <div class="lower-content pt-3">
                                            <h5 class="mb-0" style="font-size: 15px; font-weight: 500;">
                                                <a href="{{ route('blog.show', $blog->slug) }}"
                                                    style="text-decoration: none; color: #222;">
                                                    {{ $blog->judul }}
                                                </a>
                                            </h5>
                                            <p class="mb-2" style="font-size: 14px; color: #555;">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->isi), 60) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-5">
                        {{ $blogs->links() }}
                    </div>
                </div>

                <!-- Sidebar Side -->
                <div class="sidebar-side col-xl-3 col-lg-4 col-md-12 col-sm-12 left-sidebar">
                    <aside class="sidebar sticky-top">
                        <div class="sidebar-inner">

                            <!-- Search Widget -->
                            <div class="sidebar-widget-two search-box">
                                <div class="widget-content">
                                    <form method="GET" action="{{ route('blog.index') }}">
                                        <div class="form-group">
                                            <input type="search" name="search" placeholder="Search Blog"
                                                value="{{ request('search') }}" required>
                                            <button type="submit"><span class="icon fa fa-search"></span></button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Post Widget -->
                            <!-- Post Widget -->
                            <div class="sidebar-widget-two post-widget">
                                <div class="sidebar-title-two">
                                    <h5>Topik Terbaru</h5>
                                </div>
                                <div class="widget-content">
                                    @foreach ($latestBlogs as $index => $blog)
                                        <div class="post">
                                            <div class="thumb">
                                                <div class="post-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                                </div>
                                                <a href="{{ route('blog.show', $blog->slug) }}">
                                                    <img src="{{ asset('images/blog/' . $blog->gambar) }}"
                                                        alt="{{ $blog->judul }}">
                                                </a>
                                            </div>
                                            <div class="category">
                                                {{ \Carbon\Carbon::parse($blog->tanggal_terbit)->format('d M Y') }}</div>
                                            <h6><a
                                                    href="{{ route('blog.show', $blog->slug) }}">{{ \Illuminate\Support\Str::limit($blog->judul, 40) }}</a>
                                            </h6>
                                        </div>
                                    @endforeach
                                </div>
                            </div>


                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>


@endsection
