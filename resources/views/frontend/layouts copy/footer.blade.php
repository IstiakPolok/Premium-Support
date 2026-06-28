<footer class="pt-lg-5 pt-5 pb-2 footer bg-light footerMobileSection">
    <div class="container overflow-hidden">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-12">
                <!-- about company -->
                <div class="mb-4">
                    <a class="navbar-brand" href="{{ route('home_Index') }}">
                        <img src="{{ asset('/media/logo') . '/' . $logo->frontlogo }}" class="img-fluid logo-effect1"
                            style="height: 30px" alt="{{ $logo->frontlogo }}">
                    </a>
                    <div class="mt-4">
                        <p class="text-dark">
                            {{ $websiteInFo->sort_descroption }}
                        </p>
                        <div class="mt-2 text-center1">
                            <!-- Facebook -->
                            @if ($websiteInFo->facebook)
                                <a target="_blank" href="{{ $websiteInFo->facebook }}"
                                    class="btn-social btn-social-outline btn-facebook">
                                    <i class="mdi mdi-facebook fs-4"></i>
                                </a>
                            @endif

                            <!-- Instagram -->
                            @if ($websiteInFo->instagram)
                                <a target="_blank" href="{{ $websiteInFo->instagram }}"
                                    class="btn-social btn-social-outline btn-instagram">
                                    <i class="mdi mdi-instagram fs-4"></i>
                                </a>
                            @endif

                            <!-- Twitter -->
                            @if ($websiteInFo->twitter)
                                <a target="_blank" href="{{ $websiteInFo->twitter }}"
                                    class="btn-social btn-social-outline btn-twitter">
                                    <i class="mdi mdi-twitter fs-4"></i>
                                </a>
                            @endif

                            <!-- LinkedIn -->
                            @if ($websiteInFo->linkdin)
                                <a target="_blank" href="{{ $websiteInFo->linkdin }}"
                                    class="btn-social btn-social-outline btn-linkedin">
                                    <i class="mdi mdi-linkedin"></i>
                                </a>
                            @endif

                            <!-- TikTok -->
                            @if ($websiteInFo->tiktok)
                                <a target="_blank" href="{{ $websiteInFo->tiktok }}"
                                    class="btn-social btn-social-outline btn-github">
                                    <i class="fa-brands fa-tiktok"></i>
                                </a>
                            @endif

                            <!-- Pinterest -->
                            @if ($websiteInFo->pintarest)
                                <a target="_blank" href="{{ $websiteInFo->pintarest }}"
                                    class="btn-social btn-social-outline btn-twitter">
                                    <i class="fa-brands fa-pinterest"></i>
                                </a>
                            @endif

                            <!-- Reddit -->
                            @if ($websiteInFo->radit)
                                <a target="_blank" href="{{ $websiteInFo->radit }}"
                                    class="btn-social btn-social-outline btn-instagram">
                                    <i class="fa-brands fa-reddit"></i>
                                </a>
                            @endif

                            <!-- YouTube -->
                            @if ($websiteInFo->youtube)
                                <a target="_blank" href="{{ $websiteInFo->youtube }}"
                                    class="btn-social btn-social-outline btn-github">
                                    <i class="fa-brands fa-youtube"></i>
                                </a>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
            <div class="offset-lg-1 col-lg-2 col-md-3 col-6">
                <div class="mb-4">
                    <!-- list -->
                    <h3 class="fw-bold mb-3 text-dark">Company</h3>
                    <ul class="list-unstyled nav nav-footer flex-column nav-x-0">
                        <li>
                            <a href="{{ route('frontend_About_Index') }}" class="nav-link text-dark">About US</a>
                        </li>
                        <li>
                            <a href="{{ route('frontend_Sightseeing_Index') }}" class="nav-link text-dark">Sightseeing</a>
                        </li>
                        <li>
                            <a href="{{ route('frontend_Visa_Index') }}" class="nav-link text-dark">Visa</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <div class="mb-4">
                    <!-- list -->
                    <h3 class="fw-bold mb-3 text-dark">Support</h3>
                    <ul class="list-unstyled nav nav-footer flex-column nav-x-0">
                        <li>
                            <a href="{{ route('frontend_Contact_Index') }}" class="nav-link text-dark">Contact US</a>
                        </li>
                        <li>
                            <a href="{{ route('frontend_PrivacyPolicy_Index') }}" class="nav-link text-dark">Privacy
                                Policy</a>
                        </li>
                        <li>
                            <a href="{{ route('frontend_Terms_Conditions_Index') }}" class="nav-link text-dark">
                                Terms & Conditions
                            </a>
                        </li>
                    </ul>

                </div>
            </div>
            <div class="col-lg-3 col-md-12">
                <!-- contact info -->
                <div class="mb-4 p-4 bg-gray-200 rounded shadow-sm overflow-hidden">
                    <h3 class="fw-bold mb-3">
                        <i class="fas fa-envelope text-primary me-1"></i> Get in Touch
                    </h3>

                    <p class="mb-2">
                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                        <span class="text-dark fw-semibold">{{ $websiteInFo->address }}</span>
                    </p>

                    <p class="mb-2">
                        <i class="fas fa-envelope text-info me-1"></i>
                        Email: <a href="mailto:{{ $websiteInFo->email }}"
                            class="text-dark fw-semibold">{{ $websiteInFo->email }}</a>
                    </p>

                    <p class="mb-2">
                        <i class="fab fa-whatsapp text-success me-1"></i>
                        WhatsApp:
                        <a href="https://wa.me/{{ $websiteInFo->wattsup_number }}" target="_blank"
                            class="text-dark fw-semibold">
                            {{ $websiteInFo->wattsup_number }}
                        </a>
                    </p>

                    <p class="mb-3">
                        <i class="fas fa-phone-alt text-primary me-1"></i>
                        Phone:
                        <a href="tel:{{ config('psfm.contact.phone_href', '+966126969308') }}" class="text-dark fw-semibold">
                            {{ config('psfm.contact.phone_display', '+966 12 696 9308') }}
                        </a>
                    </p>

                    <div class="d-flex align-items-center">
                        <a href="#" class="me-2">
                            <img src="{{ asset('backend/assets/images/svg/appstore.svg') }}" alt="App Store"
                                class="img-fluid" style="height: 40px;">
                        </a>
                        <a href="#">
                            <img src="{{ asset('backend/assets/images/svg/playstore.svg') }}" alt="Play Store"
                                class="img-fluid" style="height: 40px;">
                        </a>
                    </div>
                </div>

            </div>
        </div>
        <div class="row align-items-center g-0 border-top py-2 mt-1">
            <!-- Desc -->
            <div class="col-md-12 col-12 text-dark">
                <span> ©
                    <span id="copyright5">
                        <script>
                            document.getElementById('copyright5').appendChild(document.createTextNode(new Date().getFullYear()));
                        </script>
                    </span>
                    {{ $websiteInFo->website_name }} | All rights reserved.
                </span>
            </div>
        </div>
    </div>
</footer>

<div id="mainContainerMenuBar" class=""
    style="position: fixed !important; bottom: 25px; right: 20px; z-index: 1000;">
    <button class="btn btn-icon btn-sm btn-light rounded-circle shadow-effect1 shadow-lg border" type="button"
        data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
        <i class="fa-solid fa-list"></i>
    </button>
</div>

