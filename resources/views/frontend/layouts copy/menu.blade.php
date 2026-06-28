{{-- { Menu Modal Body } --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Offcanvas</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close">Close</button>
    </div>
    <div class="offcanvas-body">
        <div class="card border mb-2 mb-md-0 shadow-none rounded-0">
            <div class="card-header filterButton d-flex justify-content-between">
                <h4 class="mb-0 fs-5">
                    <i class="fa-solid fa-filter me-2"></i> Menu
                </h4>
                <button type="button" class="btn-close  text-reset" data-bs-dismiss="offcanvas" aria-label="Close">
                    {{-- <i class="fa-solid fa-close me-2"></i> --}}
                </button>
            </div>

            <div class="phoneDisplay">

                {{-- {{ Colors }} --}}
                <div class="card-body border-top py-3">
                    <a class="fs-5 text-dark fw-semibold" data-bs-toggle="collapse" href="#collapseMenu" role="button"
                        aria-expanded="false" aria-controls="collapseMenu">
                        <i class="fa-solid fa-clipboard me-1"></i> Menu
                        <span class="float-end">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </a>
                    <div class="collapse show" id="collapseMenu">
                        <div class="mt-2">

                            <ul class="navbar-nav mx-auto">

                                <li class="nav-item">
                                    <a class="nav-link p-1 {{ request()->routeIs('home_Index') ? 'text-primary' : '' }}"
                                        href="{{ route('home_Index') }}">
                                        <i class="fa-solid fa-house-chimney me-1"></i> Home
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link text-primary p-1" href="{{ url()->previous() }}">
                                        <i class="fa-solid fa-circle-left me-1"></i> Previous
                                    </a>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
                {{-- {{ Colors }} --}}

                {{-- {{ Account Section }} --}}
                @auth
                    <div class="card-body border-top py-3">
                        <a class="fs-5 text-dark fw-semibold" data-bs-toggle="collapse" href="#collapseMoreMenu"
                            role="button" aria-expanded="false" aria-controls="collapseMoreMenu">
                            <i class="fa-solid fa-user me-1"></i> My Account
                            <span class="float-end">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </a>
                        <div class="collapse show" id="collapseMoreMenu">

                            <div class="mt-3">
                                <a href="{{ route('user_My_Dashboard') }}"
                                    class="pb-2 d-flex align-items-center {{ request()->routeIs('user_My_Dashboard') ? 'text-primary' : '' }}">
                                    <i class="fas fa-tachometer-alt me-2"></i> My Dashboard
                                </a>
                                <a href="{{ route('user_My_profile') }}"
                                    class="pb-2 d-flex align-items-center {{ request()->routeIs('user_My_profile') ? 'text-primary' : '' }}">
                                    <i class="fas fa-user me-2"></i> My Profile
                                </a>
                                <a href="{{ route('user_My_Change_Password') }}"
                                    class="pb-2 d-flex align-items-center {{ request()->routeIs('user_My_Change_Password') ? 'text-primary' : '' }}">
                                    <i class="fas fa-lock me-2"></i> My Update Password
                                </a>
                            </div>

                        </div>
                    </div>
                @endauth
                {{-- {{ Account Section }} --}}

                {{-- {{ More Menu }} --}}
                <div class="card-body border-top py-3">
                    <a class="fs-5 text-dark fw-semibold" data-bs-toggle="collapse" href="#collapseMoreMenu"
                        role="button" aria-expanded="false" aria-controls="collapseMoreMenu">
                        <i class="fa-solid fa-bars me-1"></i> More Menu
                        <span class="float-end">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </a>
                    <div class="collapse show" id="collapseMoreMenu">

                        <div class="mt-3">
                            <a href="{{ route('frontend_About_Index') }}"
                                class="pb-2 d-flex align-items-center {{ request()->routeIs('frontend_About_Index') ? 'text-primary' : '' }}">
                                <i class="fas fa-info-circle me-2"></i> About Us
                            </a>
                            <a href="{{ route('frontend_Contact_Index') }}"
                                class="pb-2 d-flex align-items-center {{ request()->routeIs('frontend_Contact_Index') ? 'text-primary' : '' }}">
                                <i class="fas fa-phone-alt me-2"></i> Contact Us
                            </a>
                            <a href="{{ route('frontend_PrivacyPolicy_Index') }}"
                                class="pb-2 d-flex align-items-center {{ request()->routeIs('frontend_PrivacyPolicy_Index') ? 'text-primary' : '' }}">
                                <i class="fas fa-user-shield me-2"></i> Privacy Policy
                            </a>
                            <a href="{{ route('frontend_Terms_Conditions_Index') }}"
                                class="pb-2 d-flex align-items-center {{ request()->routeIs('frontend_Terms_Conditions_Index') ? 'text-primary' : '' }}">
                                <i class="fas fa-file-contract me-2"></i> Terms & Conditions
                            </a>
                        </div>

                    </div>
                </div>
                {{-- {{ More Menu }} --}}
            </div>

            <div class="card-footer filterButton d-flex justify-content-between">
                <h4 class="mb-0 fs-5">
                    <i class="fa-solid fa-filter me-2"></i> Close
                </h4>
                <button type="button" class="btn-close  text-reset" data-bs-dismiss="offcanvas" aria-label="Close">
                    {{-- <i class="fa-solid fa-close me-2"></i> --}}
                </button>
            </div>

        </div>
    </div>
</div>
{{-- { Menu Modal Body } --}}
