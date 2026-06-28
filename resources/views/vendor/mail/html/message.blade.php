<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            <div style="text-align: center;">
                @php
                    $websiteInfo = App\Models\WebsiteInfo::first();
                    $mailLogoUrl = \App\Support\AdminBrandAssets::frontLogoUrl();
                    $mailWebsiteName = optional($websiteInfo)->website_name ?: \App\Support\Branding::displayName();
                @endphp
                <img src="{{ $mailLogoUrl }}" alt="Logo"
                    style="max-width: 220px; margin-bottom: 10px;">
            </div>
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    <div style="background-color: #ED1C24; color:#ffffff; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        {{ $slot }}
    </div>

    {{-- Subcopy --}}
    @isset($subcopy)
        <x-slot:subcopy>
            <x-mail::subcopy>
                <div style="margin-top: 15px; text-align: center; color: #999; font-size: 12px;">
                    {{ $subcopy }}
                </div>
            </x-mail::subcopy>
        </x-slot:subcopy>
    @endisset

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            <div
                style="text-align: center; color: #666; font-size: 12px; padding-top: 10px; border-top: 1px solid #ddd; margin-top: 20px;">
                <p>
                    © {{ date('Y') }} {{ $mailWebsiteName }}. {{ __('All rights reserved.') }}
                </p>
                <p style="font-size: 11px; margin: 0;">Powered by {{ $mailWebsiteName }} Mail.</p>
            </div>
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>
