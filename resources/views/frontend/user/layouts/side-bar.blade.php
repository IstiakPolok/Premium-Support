<nav class="navbar-vertical navbar">
    <div class="vh-100" data-simplebar>
        <!-- Brand logo -->
        {{-- <a class="navbar-brand" href="{{ route('home_Index') }}">
            <img style="height: 40px" src="{{ asset('/media/logo') . '/' . $logo->backlogo }}" alt="">
        </a> --}}

        <a class="navbar-brand" href="{{ route('home_Index') }}">
            <img src="{{ $portalBackLogoUrl ?? \App\Support\AdminBrandAssets::backLogoUrl($logo ?? null) }}" class="img-fluid " style="height: 32px"
                alt="PSFM Portal">
        </a>
        <!-- Navbar nav -->
        <ul class="navbar-nav flex-column" id="sideNavbar">

            <li class="nav-item bg-dark">
                <div style="font-size: 10px" class="text-white navbar-heading">PSFM Portal</div>
            </li>

            <li class="border nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('user_My_Dashboard') ? 'active_menu' : '' }}"
                    href="{{ route('user_My_Dashboard') }}">
                    <i class="fa-solid fa-house-signal me-2"></i>
                    Dashboard
                </a>
            </li>

            <li class="border nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('user_My_profile') ? 'active_menu' : '' }}"
                    href="{{ route('user_My_profile') }}">
                    <i class="fa-solid fa-user me-2"></i>
                    Profile
                </a>
            </li>

            <li class="border nav-item">
                <a class="nav-link text-dark" href="{{ route('frontend_Contact_Index') }}">
                    <i class="fa-solid fa-headset me-2"></i>
                    Contact PSFM
                </a>
            </li>

            {{-- <li class="border nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('user_My_profile') ? 'active_menu' : '' }}"
                    href="{{ route('user_My_profile') }}">
                    <i class="fe fe-settings me-2"></i> Edit Profile
                </a>
            </li> --}}

            <li class="border nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('user_My_Change_Password') ? 'active_menu' : '' }}"
                    href="{{ route('user_My_Change_Password') }}">
                    <i class="fa fa-lock me-2"></i> Security
                </a>
            </li>

            <li class="nav-item bg-dark">
                <div style="font-size: 10px" class="text-white navbar-heading">Sign Out</div>
            </li>

            <li class="border nav-item bg-danger">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link text-light">
                        <i class="fe fe-power me-2"></i> Sign Out
                    </button>
                </form>
            </li>

            <br><br><br>
        </ul>
    </div>
</nav>
