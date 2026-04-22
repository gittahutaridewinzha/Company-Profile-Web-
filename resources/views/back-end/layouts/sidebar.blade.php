<nav class="sidebar vertical-scroll ps-container ps-theme-default ps-active-y">
    <div class="logo d-flex justify-content-between">
        <a href="index.html"><img src="img/logo.png" alt=""></a>
        <div class="sidebar_close_icon d-lg-none">
            <i class="bi bi-x-lg"></i>
        </div>
    </div>

    {{-- ⬇️ Tambahkan ini --}}
    @php
        $guard = session('guard');
    @endphp

    <ul id="sidebar_menu">
        {{-- Dashboard - semua user --}}
        <li>
            <a href="{{ route('dashboard.index') }}" aria-expanded="false">
                <div class="icon_menu">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- Ini khusus admin --}}
        @if($guard == 'admin')
            <li>
                <a class="has-arrow" href="#" aria-expanded="false">
                    <div class="icon_menu">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <span>Master Data</span>
                </a>
                <ul>
                    <li><a href="/jenis-hunian">Jenis Hunian</a></li>
                    <li><a href="/ruangan">Ruangan</a></li>
                    <li><a href="/kategori-katalog">Kategori Katalog</a></li>
                    <li><a href="/comparison">Comparison</a></li>
                    <li><a href="/admin-about-us">About Us</a></li>
                    <li><a href="/whychooseus">Why Choose Us</a></li>
                    <li><a href="/timeline">Timeline</a></li>
                </ul>
            </li>

            <li>
                <a href="/config" aria-expanded="false">
                    <div class="icon_menu">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                    <span>Konfigurasi</span>
                </a>
            </li>

            <li>
                <a href="/testimoni" aria-expanded="false">
                    <div class="icon_menu">
                        <i class="bi bi-chat-left-quote"></i>
                    </div>
                    <span>Testimoni</span>
                </a>
            </li>

            <li>
                <a href="/admin-blog" aria-expanded="false">
                    <div class="icon_menu">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <span>Blog</span>
                </a>
            </li>

            <li>
                <a href="/katalog" aria-expanded="false">
                    <div class="icon_menu">
                        <i class="bi bi-collection"></i>
                    </div>
                    <span>Katalog</span>
                </a>
            </li>

            <li>
                <a href="/portfolio" aria-expanded="false">
                    <div class="icon_menu">
                        <i class="bi bi-images"></i>
                    </div>
                    <span>Portfolio</span>
                </a>
            </li>
        @endif

        {{-- Project - semua boleh admin/designer --}}
        @if($guard == 'admin' || $guard == 'designer')
            <li>
                <a href="/projects" aria-expanded="false">
                    <div class="icon_menu">
                        <i class="bi bi-kanban"></i>
                    </div>
                    <span>Project</span>
                </a>
            </li>

        @endif

    </ul>
</nav>
