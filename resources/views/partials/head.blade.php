<nav class="navbar col-lg-12 col-12 px-0 py-0 py-lg-4 d-flex flex-row">
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">

        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
        </button>

        <h4 class="font-weight-bold mb-0 d-none d-md-block mt-1 ml-2">
            Welcome back,
            {{ \Illuminate\Support\Str::title(auth()->user()->name) }}
        </h4>

        <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item">
                <h4 class="mb-0 font-weight-bold d-none d-xl-block">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y H:i') }}
                </h4>
            </li>
        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
            data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
        </button>
    </div>

    <div class="navbar-menu-wrapper navbar-search-wrapper d-none d-lg-flex align-items-center">
        <ul class="navbar-nav mr-lg-2"></ul>

        <ul class="navbar-nav navbar-nav-right">

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle position-relative" href="#" data-toggle="dropdown"
                    id="notificationDropdown">

                    <i class="fa-regular fa-bell text-dark" style="font-size:22px;"></i>

                    @if($navbarUnreadCount > 0)
                        <span class="badge badge-danger badge-pill position-absolute" style="top:5px; right:5px;">
                            {{ $navbarUnreadCount }}
                        </span>
                    @endif
                </a>

                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="notificationDropdown"
                    style="width: auto; max-height: 400px; overflow-y: auto;">

                    <h6 class="dropdown-header">Notifikasi</h6>

                    @forelse($navbarNotifications as $notif)
                        <a href="{{ route('admin.notifications.read', $notif->id) }}"
                            class="dropdown-item {{ !$notif->is_read ? 'bg-light' : '' }}">

                            <div class="d-flex flex-column">
                                <span class="font-weight-bold">
                                    {{ $notif->title }}
                                </span>

                                <span class="small text-muted">
                                    {{ $notif->message }}
                                </span>

                                <span class="small text-muted mt-1">
                                    {{ $notif->created_at->diffForHumans() }}
                                </span>
                            </div>

                        </a>

                    @empty
                        <div class="dropdown-item text-center text-muted">
                            Tidak ada notifikasi
                        </div>
                    @endforelse

                    <div class="dropdown-divider"></div>
                </div>
            </li>

            {{-- 👤 PROFILE --}}
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                    <i class="mdi mdi-account-circle text-secondary" style="font-size:30px"></i>
                    <span class="nav-profile-name">
                        {{ \Illuminate\Support\Str::title(auth()->user()->name) }}
                    </span>
                </a>

                <div class="dropdown-menu dropdown-menu-right navbar-dropdown">

                    <a href="{{ route('profile') }}" class="dropdown-item">
                        <i class="mdi mdi-settings text-primary"></i>
                        Settings
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="dropdown-item">
                        @csrf
                        <button class="btn btn-sm">
                            <i class="mdi mdi-logout text-danger"></i>
                            Logout
                        </button>
                    </form>

                </div>
            </li>

        </ul>
    </div>
</nav>