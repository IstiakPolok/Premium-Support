<div class="header">
    <!-- navbar -->
    <nav class="navbar-default navbar navbar-expand-lg">
        <button id="nav-toggle" type="button" class="btn btn-link p-0 border-0 bg-transparent text-dark" aria-label="Toggle portal navigation">
            <i class="fe fe-menu"></i>
        </button>
        <div class="ms-lg-3 d-none d-lg-flex align-items-center gap-2 portal-topbar-links" aria-label="Portal quick links">
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('user_My_Dashboard') }}">Dashboard</a>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('user_My_profile') }}">Profile</a>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('user_My_Change_Password') }}">Security</a>
        </div>
        <!--Navbar nav -->
        <div class="ms-auto d-flex">
            <button type="button" class="form-check form-switch theme-switch btn btn-light btn-icon rounded-circle" aria-label="Toggle portal theme">
                <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                <label class="form-check-label" for="flexSwitchCheckDefault"></label>
            </button>
            <ul class="navbar-nav navbar-right-wrap ms-2 d-flex nav-top-wrap">
                <!-- List -->
                <li class="dropdown ms-2">
                    <button class="rounded-circle border-0 bg-transparent p-0" type="button" id="dropdownUser" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <div class="avatar avatar-md avatar-indicators avatar-online">
                            <img alt="{{ (auth()->user()->name ?? 'PSFM portal user') . ' profile photo' }}" src="{{ $authUserImagePath }}"
                                class="rounded-circle">
                        </div>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                        <div class="dropdown-item">
                            <div class="d-flex">
                                <div class="avatar avatar-md avatar-indicators avatar-online">
                                    <img alt="{{ (auth()->user()->name ?? 'PSFM portal user') . ' profile photo' }}" src="{{ $authUserImagePath }}"
                                        class="rounded-circle">
                                </div>
                                <div class="ms-3 lh-1">
                                    <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                                    <p class="mb-0 text-muted">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <ul class="list-unstyled">
                            <li>
                                <a class="dropdown-item" href="{{ route('user_My_Dashboard') }}">
                                    <i class="fa-solid fa-house-signal me-2"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('user_My_profile') }}">
                                    <i class="fa-solid fa-house-signal me-2"></i> My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('user_My_Change_Password') }}">
                                    <i class="fa fa-lock me-2"></i> Security
                                </a>
                            </li>
                        </ul>
                        <div class="dropdown-divider"></div>
                        <ul class="list-unstyled">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fe fe-power me-2"></i> Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</div>
