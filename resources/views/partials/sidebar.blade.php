<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        <li class="nav-item sidebar-category">
            <p>{{ env('APP_NAME', 'SIYANBLIK KARANGASEM') }}</p>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="mdi mdi-view-quilt menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>

        <li class="nav-item sidebar-category">
            <p>Menu</p>
        </li>

        {{-- ADMIN ONLY --}}
        @if(auth()->user()->role === 'admin')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('users.index') }}">
                    <i class="mdi mdi-account-group menu-icon"></i>
                    <span class="menu-title">Pengguna</span>

                    @if($totalUsers > 0)
                        <div class="badge badge-info badge-pill">
                            {{ $totalUsers }}
                        </div>
                    @endif
                </a>
            </li>
        @endif

        {{-- BERITA ACARA --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.berita-acara.index') }}">
                <i class="mdi mdi-file-document-outline menu-icon"></i>
                <span class="menu-title">Berita Acara</span>

                @if($totalBeritaAcara > 0)
                    <div class="badge badge-primary badge-pill">
                        {{ $totalBeritaAcara }}
                    </div>
                @endif
            </a>
        </li>

        {{-- PENGAJUAN --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.progress-berita-acara.index') }}">
                <i class="mdi mdi-timeline menu-icon"></i>
                <span class="menu-title">Pengajuan</span>

                @if($totalPengajuan > 0)
                    <div class="badge badge-warning badge-pill">
                        {{ $totalPengajuan }}
                    </div>
                @endif
            </a>
        </li>

    </ul>
</nav>