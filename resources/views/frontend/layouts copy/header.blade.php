<!-- navbar login -->
{{-- <nav class="navbar navbar-expand-lg"> --}}
<nav class="navbar navbar-expand-lg" style="position: fixed; width:100%; z-index: 99999 !important;">
    <style>
        @media only screen and (max-width: 400px) {
            .container-fluid-mdv {
                max-width: 800px !important;
                /* width: 1000% !important; */
            }
        }
    </style>
    {{-- <div class="container-fluid px-0"> --}}
    <div class="container container-fluid-mdv p-0 px-md-3">
        {{-- <div class="container"> --}}
        <div class="d-flex">
            {{-- <a class="navbar-brand" href="{{ route('home_Index') }}">
                <img src="{{ asset('/media/logo') . '/' . $logo->frontlogo }}" class="img-fluid logo-effect1"
                    style="height: 30px" alt="{{ $logo->frontlogo }}">
            </a> --}}
        </div>
        <div class="order-lg-3">
            <div class="d-flex align-items-center">
                @auth
                    <ul class="navbar-nav navbar-right-wrap mx-2- flex-row">

                        <li class="dropdown ms-2 d-inline-block position-static">
                            <a class="rounded-circle" href="#45435" data-bs-toggle="dropdown" data-bs-display="static"
                                aria-expanded="false">
                                <a href="{{ route('user_My_Dashboard') }}">
                                    <div class="avatar avatar-md avatar-indicators avatar-online">
                                        <img alt="avatar" src="{{ $authUserImagePath }}" class="rounded-circle">
                                    </div>
                                </a>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end position-absolute mx-3 my-5">
                                <div class="dropdown-item">
                                    <div class="d-flex">
                                        <div class="avatar avatar-md avatar-indicators avatar-online">
                                            <img alt="avatar" src="{{ $authUserImagePath }}" class="rounded-circle">
                                        </div>
                                        <div class="ms-3 lh-1">
                                            <h5 class="mb-1">{{ $authUser->name }}</h5>
                                            <p class="mb-0 text-muted">{{ $authUser->email }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <ul class="list-unstyled">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('user_My_Dashboard') }}">
                                            <i class="fe fe-user me-2"></i>Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('user_My_profile') }}">
                                            <i class="fe fe-settings me-2"></i>Settings
                                        </a>
                                    </li>
                                </ul>
                                <div class="dropdown-divider"></div>
                                <ul class="list-unstyled">
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="dropdown-item btn btn-danger w-100 d-none d-lg-block">
                                                <i class="fe fe-power me-2"></i>Sign Out
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm1 ms-2 btn-effect">
                        <i class="fas fa-sign-in-alt me-1"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm1 ms-1 d-none d-lg-block btn-effect">
                        <i class="fas fa-user-plus me-1"></i> Register
                    </a>
                @endguest
            </div>
        </div>

        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="navbar-default">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home_Index') ? 'active' : '' }}"
                        href="{{ route('home_Index') }}">
                        <i class="fa-solid fa-house me-1"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('frontend_Tickets_Index') ? 'active' : '' }}"
                        href="{{ route('frontend_Tickets_Index') }}">
                        <i class="fa-solid fa-ticket me-1"></i> Tickets
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('frontend_Hotel_Index') ? 'active' : '' }}"
                        href="{{ route('frontend_Hotel_Index') }}">
                        <i class="fa-solid fa-hotel me-1"></i> Hotel
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('frontend_About_Index', 'frontend_Faqs_Index', 'frontend_Blog_Index', 'frontend_Blog_Single', 'frontend_SuccessStory_Index', 'frontend_Terms_Conditions_Index', 'frontend_Return_Refund_Policy_Index', 'frontend_PrivacyPolicy_Index', 'frontend_Contact_Index') ? 'active' : '' }}"
                        href="#" id="navbarLanding" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <i class="fa-solid fa-briefcase me-1"></i> More
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarLanding">
                        <li>
                            <a href="{{ route('frontend_About_Index') }}" class="dropdown-item border-bottom">
                                <i class="fas fa-info-circle me-1"></i> About Us
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('frontend_Contact_Index') }}" class="dropdown-item border-bottom">
                                <i class="fas fa-phone-alt me-1"></i> Contact Us
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('frontend_PrivacyPolicy_Index') }}" class="dropdown-item border-bottom">
                                <i class="fas fa-user-shield me-1"></i> Privacy Policy
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('frontend_Terms_Conditions_Index') }}"
                                class="dropdown-item border-bottom">
                                <i class="fa-solid fa-file-contract me-1"></i>Terms & Condition
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-primary" href="{{ url()->previous() }}">
                        <i class="fa-solid fa-circle-left"></i>
                    </a>
                </li>
            </ul>

        </div>

    </div>
</nav>
