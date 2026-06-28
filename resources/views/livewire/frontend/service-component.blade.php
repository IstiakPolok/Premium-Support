<div class="py-5 bg-gray-100">
    <div class="container">
        <div class="row g-4">

            <div class="mb-4">
                <input type="text" wire:model.live="search" class="form-control" placeholder="Search Service..." />
            </div>

            @php
                $serviceNames = trans('site.service_names');
                $serviceSummaries = trans('site.service_summaries');
            @endphp

            @foreach ($services as $index => $service)
                @php
                    $serviceTitle = data_get($serviceNames, $service->slug, $service->title);
                    $serviceSummary = data_get($serviceSummaries, $service->slug, null)
                        ?: \Illuminate\Support\Str::limit(strip_tags((string) $service->sort_description), 120);
                @endphp
                <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 service-item-animation"
                    style="animation-delay: {{ 0.1 * ($index + 1) }}s;">
                    <article class="card-hover shadow p-0 service-card psfm-live-service-card d-flex flex-column">
                        <a href="{{ route('frontend_Service_Single', $service->slug) }}" class="card-img-top psfm-live-service-media" data-psfm-event="service_card_cta_click" data-psfm-service="{{ $service->slug }}">
                            <img
                                loading="lazy" src="{{ asset('/media/service') . '/' . $service->image }}"
                                alt="{{ $serviceTitle }}">
                        </a>
                        <div class="card-body psfm-live-service-body d-flex flex-column">
                            <span class="psfm-live-service-eyebrow">{{ app()->getLocale() === 'ar' ? 'خدمة PSFM' : 'PSFM Service' }}</span>
                            <a href="{{ route('frontend_Service_Single', $service->slug) }}"
                                class="text-inherit flex-grow-1">
                                <h5 class="wave-text mb-1-">{{ $serviceTitle }}</h5>
                                <p class="p-0 m-0">{{ $serviceSummary }}</p>
                            </a>
                            <a href="{{ route('frontend_Service_Single', $service->slug) }}" class="btn btn-outline-primary btn-sm w-100 mt-3" data-psfm-event="service_card_cta_click" data-psfm-service="{{ $service->slug }}">
                                <span class="wave-text">{{ __('site.buttons.learn_more') }}</span>
                                <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach

            <!-- Card Footer -->
            <div class="py-3">
                {{-- {{ $services->links('vendor.pagination.bootstrap-5') }} --}}
                {{-- {{ $services->links() }} --}}
                {{ $services->links('vendor.livewire.bootstrap') }}
            </div>

        </div>
    </div>
</div>
