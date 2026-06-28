@extends('frontend.layouts.master')
@php
    $contact = config('psfm.contact');
    $isArabic = app()->getLocale() === 'ar';
    $projectCopy = $isArabic ? [
        'home' => 'الرئيسية',
        'projects' => 'أعمال ومشاريع PSFM',
        'eyebrow' => 'نموذج من أعمال PSFM',
        'default_title' => 'نموذج مشروع من PSFM',
        'default_summary' => 'نموذج من أعمال PSFM في إدارة المرافق أو توريد القوى العاملة أو التنظيف أو الصيانة أو الأعمال الفنية أو المدنية أو المقاولات داخل المملكة العربية السعودية.',
        'image_suffix' => 'نموذج مشروع من PSFM في السعودية',
        'about_name' => 'خدمات إدارة المرافق ودعم المشاريع في السعودية',
        'cta_title' => 'هل تحتاج إلى إدارة مرافق أو دعم مشاريع في السعودية؟',
        'cta_copy' => 'تواصل مع PSFM لدعم توريد القوى العاملة والتنظيف والتدبير والصيانة والتكييف والكهرباء والسباكة والأعمال المدنية وMEP والمقاولات في مختلف مناطق المملكة.',
        'call' => 'اتصل',
        'whatsapp' => 'واتساب الآن',
        'request' => 'طلب عرض فني',
        'share' => 'مشاركة هذا المشروع:',
        'related_tagline' => 'نماذج أعمال ذات صلة',
        'related_title' => 'المزيد من نماذج تنفيذ PSFM',
        'view_project' => 'عرض المشروع',
        'related_alt_suffix' => 'نموذج مشروع ذو صلة من PSFM',
    ] : [
        'home' => 'Home',
        'projects' => 'Projects',
        'eyebrow' => 'PSFM Project Highlight',
        'default_title' => 'PSFM Project Highlight',
        'default_summary' => 'PSFM project highlight covering facility management, manpower, cleaning, maintenance, technical, civil works, or contracting support in Saudi Arabia.',
        'image_suffix' => 'PSFM project highlight in Saudi Arabia',
        'about_name' => 'Facility management and project support services in Saudi Arabia',
        'cta_title' => 'Need Facility Management or Project Support in Saudi Arabia?',
        'cta_copy' => 'Contact PSFM for manpower supply, cleaning, housekeeping, maintenance, AC/HVAC, electrical, plumbing, civil works, MEP, and contracting support across KSA.',
        'call' => 'Call',
        'whatsapp' => 'WhatsApp Now',
        'request' => 'Get a Proposal',
        'share' => 'Share this project:',
        'related_tagline' => 'Related Project Highlights',
        'related_title' => 'More PSFM Delivery Examples',
        'view_project' => 'View Project',
        'related_alt_suffix' => 'PSFM related project highlight',
    ];
    $localizedProjectField = static function ($project, string $field) use ($isArabic): ?string {
        if ($isArabic) {
            $arabicValue = trim((string) ($project->{$field . '_ar'} ?? ''));

            if ($arabicValue !== '') {
                return $arabicValue;
            }
        }

        $value = trim((string) ($project->{$field} ?? ''));

        return $value !== '' ? $value : null;
    };
    $projectRouteKey = $projectRouteKey ?? ($project->slug ?: $project->id);
    $projectTitle = $localizedProjectField($project, 'title') ?: $projectCopy['default_title'];
    $projectSummary = $localizedProjectField($project, 'meta_description') ?: $localizedProjectField($project, 'sort_description') ?: $projectCopy['default_summary'];
    $projectDescription = $localizedProjectField($project, 'description') ?: (string) $project->description;
    $projectUrl = route('frontend_Project_Single', $projectRouteKey);
    $localizedProjectUrl = \App\Support\LocalizedSeoUrl::forLocale($projectUrl, app()->getLocale());
    $projectImage = asset('/media/project') . '/' . ($project->image ?? 'default.png');
    $projectSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebPage',
                '@id' => $localizedProjectUrl . '#webpage',
                'url' => $localizedProjectUrl,
                'name' => $projectTitle,
                'description' => $projectSummary,
                'isPartOf' => [
                    '@id' => 'https://' . $contact['website'] . '/#website',
                ],
                'about' => [
                    '@type' => 'Service',
                    'name' => $projectCopy['about_name'],
                    'areaServed' => 'Saudi Arabia',
                    'provider' => [
                        '@type' => 'Organization',
                        'name' => 'Premium Support Facility Management Ltd',
                    ],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $projectUrl . '#breadcrumb',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => $projectCopy['home'],
                        'item' => \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale()),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => $projectCopy['projects'],
                        'item' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Project_Index'), app()->getLocale()),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $projectTitle,
                        'item' => $localizedProjectUrl,
                    ],
                ],
            ],
        ],
    ];
@endphp
@section('title', $projectTitle)
@section('meta_title', $localizedProjectField($project, 'meta_title') ?: $projectTitle . ' | PSFM')
@section('meta_description', $projectSummary)
@section('meta_keywords', $localizedProjectField($project, 'meta_keywords'))
@section('meta_image', $projectImage)
@section('canonical', $projectUrl)
@push('head')
    <script type="application/ld+json">{!! json_encode($projectSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@section('content')

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $projectTitle }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale()) }}"><i class="far fa-home"></i> {{ $projectCopy['home'] }}</a></li>
                    <li><a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Project_Index'), app()->getLocale()) }}">{{ $projectCopy['projects'] }}</a></li>
                    <li class="active">{{ $projectTitle }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">{{ $projectSummary }}</p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ app()->getLocale() === 'ar' ? 'مزايا تنفيذ المشروع' : 'Project delivery strengths' }}">
                    <span><i class="fa-solid fa-clipboard-check"></i>{{ app()->getLocale() === 'ar' ? 'نطاق واضح' : 'Clear Scope' }}</span>
                    <span><i class="fa-solid fa-user-shield"></i>{{ app()->getLocale() === 'ar' ? 'إشراف جودة' : 'Quality Supervision' }}</span>
                    <span><i class="fa-solid fa-handshake-angle"></i>{{ app()->getLocale() === 'ar' ? 'دعم طويل الأمد' : 'Long-Term Support' }}</span>
                </div>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}


    <!-- Single Project -->
    <section class="pt-lg-3 pb-lg-6 pt-3 pb-12 bg-gray-100">
        <div class="container">
            <!-- Card -->
            <article class="card blog-detail-card project-detail-card mb-4">
                <div class="project-detail-media">
                    @include('frontend.component.optimized-image', [
                        'directory' => 'project',
                        'filename' => $project->image,
                        'alt' => $projectTitle . ' - ' . $projectCopy['image_suffix'],
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                        'class' => 'w-100 project-detail-image',
                        'sizes' => '100vw',
                    ])
                </div>

                <div class="card-body">
                    <span class="blog-detail-eyebrow">{{ $projectCopy['eyebrow'] }}</span>
                    <h1 class="h3">{{ $projectTitle }}</h1>
                    <p class="blog-detail-summary">{{ $projectSummary }}</p>
                    {!! $projectDescription !!}

                    <div class="psfm-project-cta">
                        <div>
                            <h2>{{ $projectCopy['cta_title'] }}</h2>
                            <p>{{ $projectCopy['cta_copy'] }}</p>
                        </div>
                        <div class="psfm-project-cta-actions">
                            <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn" data-psfm-event="call_click" data-psfm-cta="project_detail_call">{{ $projectCopy['call'] }} {{ $contact['phone_display'] }} <i class="far fa-phone"></i></a>
                            <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="project_detail_whatsapp">{{ $projectCopy['whatsapp'] }} <i class="fab fa-whatsapp"></i></a>
                            <a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale()) }}" class="theme-btn-white" data-psfm-event="quote_click" data-psfm-cta="project_detail_quote">{{ $projectCopy['request'] }} <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="social-media mt-3">
                        <style>
                            #social-links ul {
                                padding: 0px;
                            }

                            #social-links ul li {
                                display: inline-block;
                            }

                            #social-links ul li {
                                padding: 4px 15px;
                                margin: 4px;
                                font-size: 25px;
                                color: #5A39FA;
                                background-color: white;
                                box-shadow: 2px 2px 10px #5A39FA;
                                border-radius: 5px;
                            }
                        </style>

                        @php
                            $shareButtons = \Share::page(
                                $localizedProjectUrl,
                                $projectTitle,
                            )
                                ->facebook()
                                ->twitter()
                                ->linkedin()
                                ->reddit()
                                ->telegram()
                                ->whatsapp();
                            $shareButtonsHtml = preg_replace('/\s(?:target|rel)="[^"]*"/i', '', (string) $shareButtons);
                            $shareButtonsHtml = preg_replace('/<a\s+/i', '<a target="_blank" rel="noopener noreferrer" ', $shareButtonsHtml);
                        @endphp

                        <b class="">
                            {{ $projectCopy['share'] }}
                        </b>

                        <div class="mt-2" id="social-links">
                            <ul>
                                {!! $shareButtonsHtml !!}
                            </ul>
                        </div>

                    </div>
                </div>
            </article>

            @if ($relatedProjects->count() > 0)
                <div class="project-related-grid">
                    <div class="site-heading mb-4">
                        <span class="site-title-tagline">{{ $projectCopy['related_tagline'] }}</span>
                        <h2 class="site-title">{{ $projectCopy['related_title'] }}</h2>
                    </div>
                    <div class="row">
                        @foreach ($relatedProjects as $relatedProject)
                            @php
                                $relatedProjectRouteKey = $relatedProject->slug ?: $relatedProject->id;
                                $relatedProjectTitle = $localizedProjectField($relatedProject, 'title') ?: $projectCopy['default_title'];
                                $relatedProjectSummary = $localizedProjectField($relatedProject, 'sort_description') ?: $projectCopy['default_summary'];
                                $relatedProjectUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Project_Single', $relatedProjectRouteKey), app()->getLocale());
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <div class="blog-item">
                                    <div class="blog-item-img">
                                        @include('frontend.component.optimized-image', [
                                            'directory' => 'project',
                                            'filename' => $relatedProject->image,
                                            'alt' => $relatedProjectTitle . ' - ' . $projectCopy['related_alt_suffix'],
                                            'loading' => 'lazy',
                                            'class' => 'w-100',
                                            'sizes' => '(max-width: 768px) 100vw, 420px',
                                        ])
                                    </div>
                                    <div class="blog-item-info">
                                        <h3 class="blog-title">
                                            <a href="{{ $relatedProjectUrl }}">{{ $relatedProjectTitle }}</a>
                                        </h3>
                                        <p class="blog-text">{{ $relatedProjectSummary }}</p>
                                        <a class="theme-btn" href="{{ $relatedProjectUrl }}">{{ $projectCopy['view_project'] }} <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
    <!-- Single Project -->

@endsection
