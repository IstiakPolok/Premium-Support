<div>
    <div class="py-5 bg-gray-200">
        <div class="container">
            <div class="row">

                <div class="col-12 mb-4">
                    <input type="text" wire:model.live="search" class="form-control" placeholder="Search Blog..." />
                </div>

                <style>
                    .text-truncate-line-2 {
                        display: -webkit-box;
                        -webkit-line-clamp: 2;
                        -webkit-box-orient: vertical;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        min-height: 3em;
                    }
                </style>
                @foreach ($blogs as $service)
                    <div class="col-12 col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-12 p-2">
                        <!-- Card -->
                        <div class="card card-hover p-0">
                            <a href="{{ route('frontend_Service_Single', $service->slug) }}" class="card-img-top">
                                <img style="width: 100% !important; height: auto; aspect-ratio: 1/1; object-fit: cover;"
                                    src="{{ asset('/media/blog') . '/' . $service->image }}"
                                    alt="{{ $service->title }}">
                            </a>
                            <!-- Card Body -->
                            <div class="card-body p-2">
                                <h4 class="mb-2 text-truncate-line-2 ">
                                    <a href="{{ route('frontend_Service_Single', $service->slug) }}"
                                        class="text-inherit" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Category: {{ $service->categories ?? 'N/A' }}!">
                                        {{ $service->title }}
                                    </a>
                                </h4>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Card Footer -->
                <div class="py-3">
                    {{-- {{ $services2->links('vendor.pagination.bootstrap-5') }} --}}
                    {{-- {{ $services2->links() }} --}}
                    {{ $blogs->links('vendor.livewire.bootstrap') }}
                </div>


            </div>
        </div>
    </div>

</div>
