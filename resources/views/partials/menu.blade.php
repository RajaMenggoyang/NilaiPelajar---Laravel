@if(isset($side))
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="{{ $settings['logo_header_color'] ?? 'dark' }}">
                <a href="{{ route('dashboard') }}" class="logo">
                    @if(isset($settings['website_logo']))
                        <img src="{{ asset('storage/' . $settings['website_logo']) }}" alt="navbar brand" class="navbar-brand" height="40">
                    @else
                        <span class="navbar-brand fw-bold text-white">{{ $settings['website_name'] ?? 'Akademika' }}</span>
                    @endif
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
            <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav nav-secondary">
                    @can('dashboard.view')
                    <li class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    @endcan

                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Management</h4>
                    </li>

                    <li class="nav-item {{ Request::is('students*') || Request::is('rombels*') || Request::is('users*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#akun-dropdown">
                            <i class="fas fa-users-cog"></i>
                            <p>Manajemen Akun</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ Request::is('students*') || Request::is('rombels*') || Request::is('users*') ? 'show' : '' }}" id="akun-dropdown">
                            <ul class="nav nav-collapse">
                                @can('student.view')
                                <li class="{{ Request::is('students*') || Request::is('rombels*') ? 'active' : '' }}">
                                    <a href="{{ route('students.index') }}">
                                        <span class="sub-item">Data Siswa</span>
                                    </a>
                                </li>
                                @endcan
                                @can('user.view')
                                <li class="{{ Request::is('users*') && request('role') == 'guru' ? 'active' : '' }}">
                                    <a href="{{ route('users.index', ['role' => 'guru']) }}">
                                        <span class="sub-item">Data Guru</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('users*') && request('role') == 'kepsek' ? 'active' : '' }}">
                                    <a href="{{ route('users.index', ['role' => 'kepsek']) }}">
                                        <span class="sub-item">Data Kepsek</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('users*') && !request()->has('role') ? 'active' : '' }}">
                                    <a href="{{ route('users.index') }}">
                                        <span class="sub-item">Manajemen Admin</span>
                                    </a>
                                </li>
                                @endcan
                            </ul>
                        </div>
                    </li>

                    @can('nilai.view')
                    <li class="nav-item {{ Request::is('nilais*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#nilai-dropdown">
                            <i class="fas fa-file-signature"></i>
                            <p>Data Nilai</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ Request::is('nilais*') ? 'show' : '' }}" id="nilai-dropdown">
                            <ul class="nav nav-collapse">
                                <li class="{{ Request::routeIs('nilais.index') ? 'active' : '' }}">
                                    <a href="{{ route('nilais.index') }}">
                                        <span class="sub-item">Input Nilai</span>
                                    </a>
                                </li>
                                @can('nilai.matrix')
                                <li class="{{ Request::routeIs('nilais.matrix') ? 'active' : '' }}">
                                    <a href="{{ route('nilais.matrix') }}">
                                        <span class="sub-item">Matrix Nilai</span>
                                    </a>
                                </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                    @endcan

                    @can('settings.view')
                    <li class="nav-item {{ Request::is('settings*') ? 'active' : '' }}">
                        <a href="{{ route('settings.index') }}">
                            <i class="fas fa-cogs"></i>
                            <p>Settings</p>
                        </a>
                    </li>
                    @endcan

                    <li class="nav-item {{ Request::is('logs*') ? 'active' : '' }}">
                        <a href="{{ route('logs.index') }}">
                            <i class="fas fa-history"></i>
                            <p>History</p>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Sidebar -->
@endif

@if(isset($nav))
    <!-- Navbar Header -->
    <div class="main-header">
        <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="{{ $settings['logo_header_color'] ?? 'dark' }}">
                <a href="{{ route('dashboard') }}" class="logo">
                    @if(isset($settings['website_logo']))
                        <img src="{{ asset('storage/' . $settings['website_logo']) }}" alt="navbar brand" class="navbar-brand" height="30">
                    @else
                        <span class="navbar-brand fw-bold text-white">{{ $settings['website_name'] ?? 'Akademika' }}</span>
                    @endif
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
            <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
            <div class="container-fluid">
                <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                    <li class="nav-item topbar-user dropdown hidden-caret">
                        <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                            <div class="avatar-sm">
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="..." class="avatar-img rounded-circle" />
                            </div>
                            <span class="profile-username">
                                <span class="op-7">Hi,</span>
                                <span class="fw-bold">{{ Auth::user()->name }}</span>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-user animated fadeIn">
                            <div class="dropdown-user-scroll scrollbar-outer">
                                <li>
                                    <div class="user-box">
                                        <div class="avatar-lg">
                                            <img src="{{ Auth::user()->profile_photo_url }}" alt="image profile" class="avatar-img rounded" />
                                        </div>
                                        <div class="u-text">
                                            <h4>{{ Auth::user()->name }}</h4>
                                            <p class="text-muted">{{ Auth::user()->email }}</p>
                                            <a href="{{ route('profile.edit') }}" class="btn btn-xs btn-secondary btn-sm">View Profile</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">My Profile</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </li>
                            </div>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End Navbar -->
    </div>
@endif

@if(isset($script))
    <!-- Core JS Files -->
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <!-- jQuery Scrollbar -->
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <!-- Chart JS -->
    <script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>
    <!-- jQuery Sparkline -->
    <script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
    <!-- Chart Circle -->
    <script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>
    <!-- Datatables -->
    <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>
    <!-- Bootstrap Notify -->
    <script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
    <!-- jQuery Vector Maps -->
    <script src="{{ asset('assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/world.js') }}"></script>
    <!-- Sweet Alert -->
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <!-- Kaiadmin JS -->
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

    <script>
      $(window).on('load', function() {
        // Smoothly fade out the preloader
        $('#preloader').fadeOut('slow', function() {
          $(this).remove();
          $('body').addClass('loaded');
        });
      });

      // Show loader on form submission (Ajax-friendly)
      $(document).on('submit', 'form', function() {
        var btn = $(this).find('button[type="submit"]');
        if (!btn.hasClass('no-loader')) {
          var originalHtml = btn.html();
          btn.prop('disabled', true);
          btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Loading...');
          
          // Fallback to restore button if form processing fails (e.g. validation)
          // For full page reloads, this won't matter as a new page will load
          setTimeout(function() {
            if (btn.prop('disabled')) {
              btn.prop('disabled', false);
              btn.html(originalHtml);
            }
          }, 5000);
        }
      });
    </script>
@endif
