@extends('front-end.layouts.main')

@section('content')
<!-- Page Title -->
<section class="page-title">
    <div class="auto-container">
        <h4>{{ $blog->judul }}</h4>
        <ul class="bread-crumb clearfix">
            <li><a href="/blog">Blog</a></li>
            <li>Blog</li>
            <li>{{ $blog->judul }}</li>
        </ul>
    </div>
</section>

<div class="sidebar-page-container">
    <div class="auto-container">
        <div class="row clearfix">
            <!-- Content Side -->
            <div class="content-side col-xl-9 col-lg-8 col-md-12 col-sm-12 right-sidebar">
                <div class="blog-detail">
                    <div class="inner-box">
                        <div class="image">
                            <img src="{{ asset('images/blog/' . $blog->gambar) }}" alt="{{ $blog->judul }}" />
                            <div class="post-date">{{ $blog->created_at->format('d') }} <br> {{ $blog->created_at->format('M') }}</div>
                        </div>
                        <div class="lower-content">

                            <h3>{{ $blog->judul }}</h3>
                            <ul class="post-meta d-flex align-items-center flex-wrap">
                                <li>
                                    <span class="author">
                                        <img src="{{ asset('images/resource/author-4.jpg') }}" alt="" />
                                    </span>
                                    {{ $blog->author ?? 'Admin' }} /
                                    <span>{{ $blog->created_at->diffForHumans() }}</span>
                                </li>
                                <li><span class="icon flaticon-bubble-chat"></span>0</li>
                                <li><span class="icon flaticon-clock"></span>{{ \Illuminate\Support\Str::wordCount(strip_tags($blog->isi)) / 200 }} min Read</li>
                            </ul>

                            {!! $blog->isi !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Side -->
            <div class="sidebar-side col-xl-3 col-lg-4 col-md-12 col-sm-12 left-sidebar">
                <aside class="sidebar sticky-top">
                    <div class="sidebar-inner">
                        <div class="sidebar-widget-two search-box">
                            <form method="GET" action="">
                                <div class="form-group">
                                    <input type="search" name="q" value="" placeholder="Search Blog" required>
                                    <button type="submit"><span class="icon fa fa-search"></span></button>
                                </div>
                            </form>
                        </div>

                        <div class="sidebar-widget-two post-widget">
                            <div class="sidebar-title-two">
                                <h5>Topik Populer</h5>
                            </div>
                            <div class="widget-content">
                                @foreach ($popularTopics as $key => $item)
                                    <div class="post">
                                        <div class="thumb">
                                            <div class="post-number">{{ str_pad($key + 1, 2, '0', STR_PAD_LEFT) }}</div>
                                            <a href="{{ route('blog.show', $item->slug) }}">
                                                <img src="{{ asset('images/blog/' . $item->gambar) }}" alt="{{ $item->judul }}">
                                            </a>
                                        </div>
                                        <div class="category">{{ $item->category->name ?? 'Blog' }}</div>
                                        <h6><a href="{{ route('blog.show', $item->slug) }}">{{ $item->judul }}</a></h6>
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

<section class="gallery-section">
    <div class="outer-container">
        <div class="instagram-carousel owl-carousel owl-theme">
            @for ($i = 1; $i <= 6; $i++)
                <div class="insta-gallery">
                    <img src="{{ asset('images/gallery/' . $i . '.jpg') }}" alt="" />
                    <div class="overlay-box">
                        <div class="overlay-inner">
                            <a class="lightbox-image icon flaticon-instagram" href="{{ asset('images/gallery/' . $i . '.jpg') }}"></a>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>
@endsection
