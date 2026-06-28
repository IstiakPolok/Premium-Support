<nav class="navbar-vertical navbar">
    <div class="vh-100" data-simplebar>
        <!-- Brand logo -->
        {{-- <a class="navbar-brand" href="{{ route('backend_Home_Index') }}">
            <img style="height: 40px" src="{{ asset('/media/logo') . '/' . $logo->backlogo }}" alt="">
        </a> --}}

        <a class="navbar-brand" href="{{ route('backend_Home_Index') }}">
            <img src="{{ $adminBackLogoUrl ?? \App\Support\AdminBrandAssets::backLogoUrl($logo ?? null) }}" class="img-fluid " style="height: 32px"
                alt="PSFM Admin">
        </a>
        @if (Auth::guard('admin')->check())
            @php
                $currentAdmin = Auth::guard('admin')->user();
                $canAny = fn (array $permissions) => \App\Support\AdminPermissions::canAny($currentAdmin, $permissions);
                $menuGroups = \App\Support\AdminPermissions::menuGroups();
            @endphp
            <ul class="navbar-nav flex-column" id="sideNavbar">
                @foreach ($menuGroups as $groupName => $items)
                    @php
                        $visibleItems = collect($items)->filter(fn ($item) => $canAny($item['permissions']));
                    @endphp
                    @if ($visibleItems->isNotEmpty())
                        <li class="nav-item bg-dark">
                            <div style="font-size: 10px" class="text-white navbar-heading">{{ $groupName }}</div>
                        </li>
                        @foreach ($visibleItems as $item)
                            <li class="border nav-item">
                                <a class="nav-link text-dark {{ request()->routeIs($item['active']) ? 'active_menu' : '' }}"
                                    href="{{ route($item['route']) }}">
                                    <i class="fa-solid {{ $item['icon'] }} me-2"></i>
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    @endif
                @endforeach
                <br><br><br>
            </ul>
        @endif
    </div>
</nav>
