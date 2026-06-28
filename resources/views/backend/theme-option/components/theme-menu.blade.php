<div class="card rounded-3">
    <!-- Table -->
    <div class="px-3 p-2 border {{ request()->routeIs('backend_Settings_Logo') ? 'active_menu' : '' }}">
        <a class="text-dark {{ request()->routeIs('backend_Settings_Logo') ? 'active_menu' : '' }}"
            href="{{ route('backend_Settings_Logo') }}">
            <i class="fa-solid fa-image me-2"></i>
            Logo
        </a>
    </div>
    <div class="px-3 p-2 border {{ request()->routeIs('admin_Settings_Sitemap') ? 'active_menu' : '' }}">
        <a class="text-dark {{ request()->routeIs('admin_Settings_Sitemap') ? 'active_menu' : '' }}"
            href="{{ route('admin_Settings_Sitemap') }}">
            <i class="fa-solid fa-sitemap me-2"></i>
            Sitemap
        </a>
    </div>
    <div class="px-3 p-2 border {{ request()->routeIs('admin_Settings_Cache') ? 'active_menu' : '' }}">
        <a class="text-dark {{ request()->routeIs('admin_Settings_Cache') ? 'active_menu' : '' }}"
            href="{{ route('admin_Settings_Cache') }}">
            <i class="fa-solid fa-broom me-2"></i>
            Cache Section
        </a>
    </div>
</div>
