<div class="header d-print-none">
    <div class="header-container">
        <div class="header-body">
            <!-- Left side -->
            <div class="header-body-left">
                <ul class="navbar-nav">
                    <li class="nav-item navigation-toggler">
                        <a href="#" class="nav-link"><i class="ti-menu"></i></a>
                    </li>
                    <li class="nav-item">
                        <div class="header-search-form">
{{--                            <form>--}}
{{--                                <div class="input-group">--}}
{{--                                    <div class="input-group-prepend">--}}
{{--                                        <button class="btn"><i class="ti-search"></i></button>--}}
{{--                                    </div>--}}
{{--                                    <input type="text" class="form-control" placeholder="Search something...">--}}
{{--                                    <div class="input-group-append">--}}
{{--                                        <button class="btn header-search-close-btn"><i data-feather="x"></i></button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </form>--}}
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Right side -->
            <div class="header-body-right">
                <ul class="navbar-nav">

                    <!-- Mobile search -->
{{--                    <li class="nav-item">--}}
{{--                        <a href="#" class="nav-link mobile-header-search-btn" title="Search"><i class="ti-search"></i></a>--}}
{{--                    </li>--}}

                    <!-- Dark mode toggle -->
{{--                    <li class="nav-item">--}}
{{--                        <a href="#" class="nav-link" title="Dark"><i class="fa fa-moon-o"></i></a>--}}
{{--                    </li>--}}

                    <!-- Notifications dropdown -->
{{--                    <li class="nav-item dropdown">--}}
{{--                        <a href="#" class="nav-link nav-link-notify" data-toggle="dropdown"><i class="ti-bell"></i></a>--}}
{{--                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-big">--}}
{{--                            <div class="bg-primary px-3 py-3">--}}
{{--                                <h6 class="mb-0">Notifications</h6>--}}
{{--                            </div>--}}
{{--                            <div class="dropdown-scroll">--}}
{{--                                <ul class="list-group list-group-flush">--}}
{{--                                    <li>--}}
{{--                                        <a href="#" class="list-group-item d-flex">--}}
{{--                                            <div>--}}
{{--                                                <figure class="avatar mr-3">--}}
{{--                                                    <span class="avatar-title bg-secondary-bright text-secondary rounded-circle">--}}
{{--                                                        <i class="ti-info"></i>--}}
{{--                                                    </span>--}}
{{--                                                </figure>--}}
{{--                                            </div>--}}
{{--                                            <div class="flex-grow-1">--}}
{{--                                                <p class="mb-0">No new notifications</p>--}}
{{--                                                <span class="text-muted small">Just now</span>--}}
{{--                                            </div>--}}
{{--                                        </a>--}}
{{--                                    </li>--}}
{{--                                </ul>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </li>--}}

                    <!-- Settings sidebar -->
{{--                    <li class="nav-item dropdown">--}}
{{--                        <a href="#" class="nav-link" data-sidebar-target="#settings"><i class="ti-settings"></i></a>--}}
{{--                    </li>--}}

                    <!-- User profile -->
                    <li class="nav-item dropdown">
                        <a href="{{ env('APP_URL') }}/dashboard" class="nav-link profile-nav-link">
                            <span class="mr-2 d-sm-inline d-none">{{ auth()->user()->name }}</span>
{{--                            <figure class="avatar avatar-sm">--}}
{{--                                <img src="{{ asset('file-manager/assets/media/image/user/man_avatar3.jpg') }}" class="rounded-circle" alt="avatar">--}}
{{--                            </figure>--}}
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-big">
                            <div class="text-center py-4">
{{--                                <figure class="avatar avatar-lg mb-3 border-0">--}}
{{--                                    <img src="{{ asset('file-manager/assets/media/image/user/man_avatar3.jpg') }}" class="rounded-circle" alt="avatar">--}}
{{--                                </figure>--}}
                                <h5 class="mb-0">{{ auth()->user()->name }}</h5>
                                <p class="text-muted mb-0">Credits: <strong>{{ number_format(auth()->user()->credits ?? 0, 2) }}</strong></p>
                            </div>
                            <div class="list-group list-group-flush">
                                <a href="#" class="list-group-item" data-sidebar-target="#settings">Settings</a>
                                <a href="{{ route('logout') }}" class="list-group-item text-danger"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Sign Out</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Optional right togglers -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item header-toggler">
                <a href="#" class="nav-link"><i class="ti-arrow-down"></i></a>
            </li>
            <li class="nav-item sidebar-toggler">
                <a href="#" class="nav-link"><i class="ti-cloud"></i></a>
            </li>
        </ul>
    </div>
</div>
