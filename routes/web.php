<?php

use App\Http\Controllers\Admin\AdminVisitorViewController;
use App\Http\Controllers\Admin\AdminWebsiteSEOController;
use App\Http\Controllers\AdminSettings\SettingsCacheController;
use App\Http\Controllers\AdminSettings\SettingsSitemapController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Backend\AdminAdminController;
use App\Http\Controllers\Backend\AdminAppreanceController;
use App\Http\Controllers\Backend\AdminBankController;
use App\Http\Controllers\Backend\AdminBannersController;
use App\Http\Controllers\Backend\AdminBlogsController;
use App\Http\Controllers\Backend\AdminContactController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\AdminCountryController;
use App\Http\Controllers\Backend\AdminCurrencyController;
use App\Http\Controllers\Backend\AdminFaqController;
use App\Http\Controllers\Backend\AdminLeadController;
use App\Http\Controllers\Backend\AdminProjectController;
use App\Http\Controllers\Backend\AdminPageSectionController;
use App\Http\Controllers\Backend\AdminReviewController;
use App\Http\Controllers\Backend\AdminServicesController;
use App\Http\Controllers\Backend\AdminTaxController;
use App\Http\Controllers\Backend\AdminTeamsController;
use App\Http\Controllers\Backend\AdminUserController;
use App\Http\Controllers\Backend\AdminVendorRegistrationController;
use App\Http\Controllers\Backend\AdminWebsiteInfoController;
use App\Http\Controllers\Backend\BackendClientController;
use App\Http\Controllers\Backend\PortalRequestController;
use App\Http\Controllers\Backend\AutomationCenterController;
use App\Http\Controllers\Backend\CampaignStudioController;
use App\Http\Controllers\Backend\CareerOpeningController;
use App\Http\Controllers\Backend\CopyrightMonitorController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\EmailNotificationFailureController;
use App\Http\Controllers\Backend\JobApplyController;
use App\Http\Controllers\Backend\ManagedSiteController;
use App\Http\Controllers\Backend\MediaSpeedHealthController;
use App\Http\Controllers\Backend\ProtectedMediaController;
use App\Http\Controllers\Backend\PsfmAiAgentsHubController;
use App\Http\Controllers\Backend\PsfmQaHubController;
use App\Http\Controllers\Backend\PsfmDigitalGrowthIntelligenceController;
use App\Http\Controllers\Backend\PsfmErpController;
use App\Http\Controllers\Backend\PsfmWebsiteHealthAgentController;
use App\Http\Controllers\Backend\SeoAutomationController;
use App\Http\Controllers\Frontend\AiAssistantController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\FrontendPageController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\JobController;
use App\Http\Controllers\Frontend\LeadCaptureController;
use App\Http\Controllers\Frontend\ProgrammaticSeoPageController;
use App\Http\Controllers\Frontend\SeoLandingController;
use App\Http\Controllers\Mcp\PsfmMcpController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\VendorRegistrationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PortalRequestDocumentController;
use App\Http\Controllers\User\MyDashboardController;
use App\Http\Controllers\User\MyProfileController;
use App\Http\Controllers\User\PortalSecurityController;
use App\Http\Controllers\WebsiteInfo\WebsiteAboutController;
use App\Http\Controllers\WebsiteInfo\WebsitePaymentPolicyController;
use App\Http\Controllers\WebsiteInfo\WebsitePrivacyPolicyController;
use App\Http\Controllers\WebsiteInfo\WebsiteTermsConditionController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

if (config('psfm_mcp.enabled')) {
    Route::get('/.well-known/oauth-protected-resource', [PsfmMcpController::class, 'protectedResource'])
        ->name('psfm_mcp_protected_resource');
    Route::get('/.well-known/openai-apps-challenge', function () {
        $token = (string) config('psfm_mcp.openai_apps_challenge_token');

        abort_if($token === '', 404);

        return response($token, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    })->name('psfm_mcp_openai_apps_challenge');
    Route::match(['GET', 'HEAD', 'POST'], '/sse', [PsfmMcpController::class, 'sse'])->name('psfm_mcp_sse');
    Route::post('/sse/message', [PsfmMcpController::class, 'message'])->name('psfm_mcp_message');
}

Route::get('/backend/assets/{path}', function (string $path) {
    $assetRoot = realpath(base_path('backend/assets'));

    if ($assetRoot === false) {
        return response('', 404);
    }

    $assetPath = realpath($assetRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path));

    if (
        $assetPath === false
        || ! Str::startsWith($assetPath, $assetRoot . DIRECTORY_SEPARATOR)
        || ! File::isFile($assetPath)
    ) {
        return response('', 404);
    }

    $contentTypes = [
        'css' => 'text/css; charset=UTF-8',
        'js' => 'application/javascript; charset=UTF-8',
        'json' => 'application/json; charset=UTF-8',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject',
        'map' => 'application/json; charset=UTF-8',
    ];
    $extension = Str::lower(pathinfo($assetPath, PATHINFO_EXTENSION));

    return response()->file($assetPath, [
        'Cache-Control' => 'public, max-age=31536000, immutable',
        'Content-Type' => $contentTypes[$extension] ?? 'application/octet-stream',
    ]);
})->where('path', '.*')->name('backend_assets_fallback');

Route::get('/media/{category}/{filename}', function (string $category, string $filename) {
    $publicCategories = [
        'about',
        'banner',
        'blog',
        'client',
        'page-section-items',
        'page-sections',
        'project',
        'review',
        'service',
        'team',
    ];
    $filename = \App\Support\PublicMedia::safeFilename(basename($filename));
    $extension = Str::lower(pathinfo((string) $filename, PATHINFO_EXTENSION));

    abort_unless(in_array($category, $publicCategories, true), 404);
    abort_unless($filename && in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true), 404);

    $path = base_path('media/' . $category . DIRECTORY_SEPARATOR . $filename);

    abort_unless(File::exists($path), 404);

    return response()->file($path, [
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('filename', '[^/]+')->name('public_Media_Show');

Route::post('/lead-capture', [LeadCaptureController::class, 'store'])->name('frontend_Lead_Capture');
Route::get('/sitemap.xml', function () {
    $path = base_path('sitemap.xml');

    abort_unless(\Illuminate\Support\Facades\File::exists($path), 404);

    return response()->file($path, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('frontend_Sitemap_Xml');
Route::get('/robots.txt', function () {
    $path = \Illuminate\Support\Facades\File::exists(public_path('robots.txt'))
        ? public_path('robots.txt')
        : base_path('robots.txt');

    abort_unless(\Illuminate\Support\Facades\File::exists($path), 404);

    return response()->file($path, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('frontend_Robots_Txt');
Route::get('/llms.txt', function () {
    $path = \Illuminate\Support\Facades\File::exists(public_path('llms.txt'))
        ? public_path('llms.txt')
        : base_path('llms.txt');

    abort_unless(\Illuminate\Support\Facades\File::exists($path), 404);

    return response()->file($path, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('frontend_Llms_Txt');
Route::redirect('/lims.txt', '/llms.txt', 301);


# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( SocialiteController)==> # [{( START )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
if (config('psfm.security.social_login_enabled')) {
    Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('redirectToGoogle');
    Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback'])->name('handleGoogleCallback');
}
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( SocialiteController )==> # [{( END )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( HomeController)==> # [{( START )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
// Route::get('/', [HomeController::class, 'home_Index'])->name('home_Index')->middleware('RegisterWebsite');
// Route::get("\x2f", array(HomeController::class, "\150\157\x6d\145\x5f\111\x6e\144\145\x78"))->name("\150\x6f\x6d\x65\x5f\111\156\x64\145\170");
Route::get('/', [HomeController::class, 'home_Index'])->name('home_Index');
Route::get('/search', [HomeController::class, 'home_Index_Search'])->name('home_Index_Search');
Route::get('/language/{locale}', function (Request $request, string $locale) {
    abort_unless(in_array($locale, ['en', 'ar'], true), 404);

    session(['site_locale' => $locale]);

    return redirect()->back();
})->name('frontend_Set_Locale');
Route::redirect('/en', '/?lang=en', 301)->name('frontend_English_Compatibility_Redirect');
Route::redirect('/en/', '/?lang=en', 301);
Route::redirect('/ar', '/?lang=ar', 301)->name('frontend_Arabic_Compatibility_Redirect');
Route::redirect('/ar/', '/?lang=ar', 301);

Route::redirect('/facility-management-company-in-jeddah', '/locations/facility-management-company-jeddah', 301);
Route::redirect('/facility-management-company-in-jeddah/', '/locations/facility-management-company-jeddah', 301);
Route::redirect('/facility-management-company-in-riyadh', '/locations/facility-management-company-riyadh', 301);
Route::redirect('/facility-management-company-in-riyadh/', '/locations/facility-management-company-riyadh', 301);
Route::redirect('/cleaning-company-in-jeddah', '/locations/cleaning-services-jeddah', 301);
Route::redirect('/cleaning-company-in-jeddah/', '/locations/cleaning-services-jeddah', 301);
Route::redirect('/housekeeping-services-in-riyadh', '/service/soft-services-housekeeping', 301);
Route::redirect('/housekeeping-services-in-riyadh/', '/service/soft-services-housekeeping', 301);
Route::redirect('/maintenance-company-in-jeddah', '/service/maintenance-operation-services', 301);
Route::redirect('/maintenance-company-in-jeddah/', '/service/maintenance-operation-services', 301);
Route::redirect('/manpower-supply-company-in-saudi-arabia', '/service/manpower-supply-services', 301);
Route::redirect('/manpower-supply-company-in-saudi-arabia/', '/service/manpower-supply-services', 301);
Route::redirect('/services', '/service', 301);
Route::redirect('/services/', '/service', 301);
Route::get('/service/facility-management', function (Request $request) {
    $queryString = $request->getQueryString();

    return redirect('/service/facilities-management' . ($queryString ? '?' . $queryString : ''), 301);
});
Route::get('/service/facility-management/', function (Request $request) {
    $queryString = $request->getQueryString();

    return redirect('/service/facilities-management' . ($queryString ? '?' . $queryString : ''), 301);
});
Route::redirect('/service/facility-management-services', '/service/facilities-management', 301);
Route::redirect('/service/facility-management-services/', '/service/facilities-management', 301);
Route::redirect('/ac-hvac-maintenance-services-in-jeddah', '/locations/hvac-maintenance-company-jeddah', 301);
Route::redirect('/ac-hvac-maintenance-services-in-jeddah/', '/locations/hvac-maintenance-company-jeddah', 301);
Route::redirect('/civil-works-contractor-in-saudi-arabia', '/service/civil-construction', 301);
Route::redirect('/civil-works-contractor-in-saudi-arabia/', '/service/civil-construction', 301);
Route::redirect('/technical-maintenance-services-saudi-arabia', '/service/maintenance-operation-services', 301);
Route::redirect('/technical-maintenance-services-saudi-arabia/', '/service/maintenance-operation-services', 301);

foreach ([
    'all-services-category',
    'best-facility-management-services-in-saudi-arabia-psfm',
    'housekeeping-hospitality',
    'landscape-outdoor-services-in-saudi-arabia',
    'loading-unloading-labour-in-saudi-arabia',
    'visa-travel-processing',
    'visa-and-travel-processing',
    'beauty-services',
    'pest-control',
] as $legacyServiceSlug) {
    Route::redirect('/service/' . $legacyServiceSlug, '/service', 301);
    Route::redirect('/service/' . $legacyServiceSlug . '/', '/service', 301);
}


# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( FrontendPageController)==> # [{( START )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
Route::get('/about', [FrontendPageController::class, 'frontend_About_Index'])->name('frontend_About_Index');
Route::get('/industries', [FrontendPageController::class, 'frontend_Industries_Index'])->name('frontend_Industries_Index');
Route::get('/industries/{industry}', [FrontendPageController::class, 'frontend_Industry_Single'])
    ->where('industry', '[A-Za-z0-9\-]+')
    ->name('frontend_Industry_Single');
Route::get('/rfq', [FrontendPageController::class, 'frontend_Rfq_Index'])->name('frontend_Rfq_Index');
Route::get('/tenders', [FrontendPageController::class, 'frontend_Tenders_Index'])->name('frontend_Tenders_Index');
Route::get('/case-studies', [FrontendPageController::class, 'frontend_Case_Studies_Index'])->name('frontend_Case_Studies_Index');
Route::redirect('/vendor-registration', '/vendors-registration', 301);
Route::redirect('/vendor-registration/', '/vendors-registration', 301);
Route::redirect('/vendors', '/vendors-registration', 301);
Route::redirect('/vendors/', '/vendors-registration', 301);
Route::get('/vendors-registration', [VendorRegistrationController::class, 'create'])->name('frontend_Vendor_Registration_Create');
Route::post('/vendors-registration', [VendorRegistrationController::class, 'store'])->name('frontend_Vendor_Registration_Store');
Route::get('/contact', [FrontendPageController::class, 'frontend_Contact_Index'])->name('frontend_Contact_Index');
Route::redirect('/contact-us', '/contact', 301);
Route::redirect('/contact-us/', '/contact', 301);
Route::post('/contact', [FrontendPageController::class, 'frontend_Contact_Index_DB'])->name('frontend_Contact_Index_DB');
Route::post('/ai-assistant/message', [AiAssistantController::class, 'message'])->name('frontend_Ai_Assistant_Message');
Route::post('/ai-assistant/lead', [AiAssistantController::class, 'lead'])->name('frontend_Ai_Assistant_Lead');
Route::get('/faqs', [FrontendPageController::class, 'frontend_Faqs_Index'])->name('frontend_Faqs_Index');
Route::redirect('/faq', '/faqs', 301);
Route::redirect('/faq/', '/faqs', 301);
Route::get('/privacy-policy', [FrontendPageController::class, 'frontend_PrivacyPolicy_Index'])->name('frontend_PrivacyPolicy_Index');
Route::get('/payment-policy', [FrontendPageController::class, 'frontend_PaymentPolicy_Index'])->name('frontend_PaymentPolicy_Index');
Route::get('/terms-and-conditions', [FrontendPageController::class, 'frontend_Terms_Conditions_Index'])->name('frontend_Terms_Conditions_Index');
Route::redirect('/terms-conditions', '/terms-and-conditions', 301);
Route::redirect('/terms-condition', '/terms-and-conditions', 301);
Route::redirect('/refund_returns', '/payment-policy', 301);
Route::redirect('/refund_returns/', '/payment-policy', 301);
Route::redirect('/category/furniture', '/service', 301);
Route::redirect('/category/furniture/', '/service', 301);
Route::redirect('/my-account', '/contact', 301);
Route::redirect('/my-account/', '/contact', 301);

Route::get('/teams', [FrontendPageController::class, 'frontend_Teams_Index'])->name('frontend_Teams_Index');
Route::get('/clients', [FrontendPageController::class, 'frontend_clients_Index'])->name('frontend_clients_Index');
Route::get('/reviews', [FrontendPageController::class, 'frontend_reviews_Index'])->name('frontend_reviews_Index');

Route::group(['prefix' => 'locations'], function () {
    Route::get('/', [SeoLandingController::class, 'frontend_Locations_Index'])->name('frontend_Locations_Index');
    Route::get('/{city}/{service}', [ProgrammaticSeoPageController::class, 'show'])->name('frontend_Programmatic_Location_Service');
    Route::get('/{location}', [SeoLandingController::class, 'frontend_Locations_Single'])->name('frontend_Locations_Single');
});
Route::get('/service-area/{landing}', [SeoLandingController::class, 'frontend_Service_Area_Single'])->name('frontend_ServiceArea_Single');

# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( FrontendPageController )==> # [{( END )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( BlogController)==> # [{( START )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
Route::group(['prefix' => 'blog'], function () {
    Route::get('/', [BlogController::class, 'frontend_Blog_Index'])->name('frontend_Blog_Index');
    Route::get('/{blog}', [BlogController::class, 'frontend_Blog_Single'])->name('frontend_Blog_Single');
});
Route::redirect('/news', '/blog', 301);
Route::redirect('/news/', '/blog', 301);
Route::group(['prefix' => 'project'], function () {
    Route::get('/', [BlogController::class, 'frontend_Project_Index'])->name('frontend_Project_Index');
    Route::get('/{project}', [BlogController::class, 'frontend_Project_Single'])->name('frontend_Project_Single');
});
Route::redirect('/projects', '/project', 301);
Route::redirect('/projects/', '/project', 301);
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( BlogController )==> # [{( END )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( ServiceController)==> # [{( START )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
Route::group(['prefix' => 'service'], function () {
    Route::get('/', [ServiceController::class, 'frontend_Service_Index_Canonical'])->name('frontend_Service_Index');
    Route::get('/{service}/', [ServiceController::class, 'frontend_Service_Redirect_Canonical'])
        ->where('service', '[A-Za-z0-9\-]+')
        ->name('frontend_Service_Single_Trailing_Redirect');
    Route::get('/{service}', [ServiceController::class, 'frontend_Service_Single'])->name('frontend_Service_Single');
    Route::post('/booking/', [ServiceController::class, 'frontend_Service_Booking'])->name('frontend_Service_Booking');
});
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( ServiceController )==> # [{( END )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( JobController)==> # [{( START )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
Route::group(['prefix' => 'job-apply'], function () {
    Route::get('/', [JobController::class, 'frontend_Job_Index'])->name('frontend_Job_Index');
    Route::post('/apply', [JobController::class, 'frontend_Job_Apply_Index'])->name('frontend_Job_Apply_Index');
});
Route::get('/careers', [JobController::class, 'frontend_Job_Index'])->name('frontend_Careers_Index');
Route::get('/jobs', [JobController::class, 'frontend_Job_Index'])->name('frontend_Jobs_Index');
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>( JobController )==> # [{( END )}] <== FRONTEND ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>

Route::get('/dashboard', [MyDashboardController::class, 'user_My_Dashboard'])
    ->middleware(['auth', 'portalPasswordReset'])
    ->name('dashboard');

Route::get('/employee-portal', [MyDashboardController::class, 'employeePortal'])
    ->middleware(['auth', 'portalPasswordReset'])
    ->name('employee_Portal');

Route::get('/supplier-portal', [MyDashboardController::class, 'supplierPortal'])
    ->middleware(['auth', 'portalPasswordReset'])
    ->name('supplier_Portal');

Route::middleware('auth')->group(function () {
    Route::get('/portal/password-reset-required', [PortalSecurityController::class, 'passwordResetForm'])->name('portal_Password_Reset_Required');
    Route::post('/portal/password-reset-required', [PortalSecurityController::class, 'passwordResetUpdate'])->name('portal_Password_Reset_Update');
    Route::post('/portal/request', [PortalSecurityController::class, 'storePortalRequest'])->name('portal_Request_Store');
    Route::get('/portal/request/{portalRequest}/document', [PortalRequestDocumentController::class, 'portal'])->name('portal_Request_Document_Download');
    Route::get('/profile', [MyProfileController::class, 'user_My_profile'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>(  User Profile Section )==> # [{( START )}] <== USER ==>
Route::group(['prefix' => 'user', 'middleware' => ['auth', 'portalPasswordReset']], function () {

    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
    #=====>[ISHA]======>=>{ARI}===>(  MyDashboardController )==> # [{( START )}] <== USER ==>
    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
    Route::get('/my-dashboard', [MyDashboardController::class, 'user_My_Dashboard'])->name('user_My_Dashboard');
    Route::get('/my-invoice/{id}', [MyDashboardController::class, 'user_My_Invoice'])->name('user_My_Invoice');
    Route::get('/my-invoice-download/{id}', [MyDashboardController::class, 'user_My_Invoice_Download'])->name('user_My_Invoice_Download');
    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
    #=====>[ISHA]======>=>{ARI}===>(  MyDashboardController  )==> # [{( END )}] <== USER ==>
    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
    #=====>[ISHA]======>=>{ARI}===>(  MyProfileController )==> # [{( START )}] <== USER ==>
    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
    Route::get('/my-profile', [MyProfileController::class, 'user_My_profile'])->name('user_My_profile');
    Route::post('/my-manage-profile', [MyProfileController::class, 'user_My_Manage_Profile_Update'])->name('user_My_Manage_Profile_Update');
    Route::get('/my-change-password', [MyProfileController::class, 'user_My_Change_Password'])->name('user_My_Change_Password');
    Route::post('/my-change-password', [MyProfileController::class, 'user_My_Change_Password_Update'])->name('user_My_Change_Password_Update');
    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
    #=====>[ISHA]======>=>{ARI}===>(  MyProfileController  )==> # [{( END )}] <== USER ==>
    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>

});
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
#=====>[ISHA]======>=>{ARI}===>(  User Profile Section  )==> # [{( END )}] <== USER ==>
# ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


Route::group(['prefix' => 'admin'], function () {

    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
    #=====>[ISHA]=====>=>{ARI}===>( AdminController)==> # [{( START )}] <== BACKEND ==>
    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
    Route::group(['middleware' => 'guest:admin'], function () {
        Route::match(['GET', 'POST'], '/login', [AdminController::class, 'admin_Login'])->name('admin_Login');
        Route::match(['GET', 'POST'], '/register', fn () => abort(404));
    });
    Route::post('/logout/admin', [AdminController::class, 'admin_Logout'])->name('admin_Logout');
    Route::get('/logout/admin', [AdminController::class, 'admin_Logout'])->name('admin_Logout_Legacy');
    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
    #=====>[ISHA]=====>=>{ARI}===>( AdminController )==> # [{( END )}] <== BACKEND ==>
    # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


    Route::group(['prefix' => 'dashboard', 'middleware' => ['admin', 'adminPermission']], function () {
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( DashboardController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::get('', [DashboardController::class, 'backend_Home_Index'])->name('backend_Home_Index');
        Route::get('/protected-media/{category}/{filename}', [ProtectedMediaController::class, 'show'])
            ->where('filename', '[^/]+')
            ->name('backend_Protected_Media_View');

        Route::group(['prefix' => 'erp'], function () {
            Route::get('/', [PsfmErpController::class, 'dashboard'])->name('backend_Erp_Dashboard');

            foreach ([
                'employees' => 'backend_Erp_Employees',
                'vendors' => 'backend_Erp_Vendors',
                'clients' => 'backend_Erp_Clients',
                'payroll' => 'backend_Erp_Payroll',
                'attendance' => 'backend_Erp_Attendance',
                'documents' => 'backend_Erp_Documents',
                'notifications' => 'backend_Erp_Notifications',
                'projects' => 'backend_Erp_Projects',
            ] as $erpModule => $routePrefix) {
                Route::get('/' . $erpModule, [PsfmErpController::class, 'index'])
                    ->defaults('module', $erpModule)
                    ->name($routePrefix . '_Index');
                Route::get('/' . $erpModule . '/export', [PsfmErpController::class, 'export'])
                    ->defaults('module', $erpModule)
                    ->name($routePrefix . '_Export');
                Route::post('/' . $erpModule . '/store', [PsfmErpController::class, 'store'])
                    ->defaults('module', $erpModule)
                    ->name($routePrefix . '_Store')
                    ->middleware('adminVisitor');
                Route::get('/' . $erpModule . '/{id}/edit', [PsfmErpController::class, 'edit'])
                    ->defaults('module', $erpModule)
                    ->name($routePrefix . '_Edit');
                Route::post('/' . $erpModule . '/{id}/update', [PsfmErpController::class, 'update'])
                    ->defaults('module', $erpModule)
                    ->name($routePrefix . '_Update')
                    ->middleware('adminVisitor');
            }
        });

        Route::get('/automation-center', [AutomationCenterController::class, 'index'])->name('backend_Automation_Center_Index');
        Route::get('/automation-center/report.csv', [AutomationCenterController::class, 'exportReport'])->name('backend_Automation_Center_Report_View');
        Route::post('/automation-center/approval-register/{itemKey}/update', [AutomationCenterController::class, 'updateApproval'])
            ->name('backend_Automation_Center_Approval_Update')
            ->middleware('adminVisitor');
        Route::post('/automation-center/backlink-prospects/generate', [AutomationCenterController::class, 'generateBacklinkProspects'])
            ->name('backend_Automation_Center_Backlink_Prospects_Generate')
            ->middleware('adminVisitor');
        Route::post('/automation-center/social-posts/approval-packet', [AutomationCenterController::class, 'generateSocialPostApprovalPacket'])
            ->name('backend_Automation_Center_Social_Posts_Approval_Packet')
            ->middleware('adminVisitor');
        Route::post('/automation-center/chrome-google/work-orders', [AutomationCenterController::class, 'generateChromeGoogleWorkOrders'])
            ->name('backend_Automation_Center_Chrome_Google_Work_Orders')
            ->middleware('adminVisitor');
        Route::post('/automation-center/completion-work-pack', [AutomationCenterController::class, 'prepareCompletionWorkPack'])
            ->name('backend_Automation_Center_Completion_Work_Pack')
            ->middleware('adminVisitor');
        Route::post('/automation-center/evidence-log', [AutomationCenterController::class, 'storeEvidence'])
            ->name('backend_Automation_Center_Evidence_Store')
            ->middleware('adminVisitor');
        Route::group(['prefix' => 'automation-center/qa-hub'], function () {
            Route::get('/', [PsfmQaHubController::class, 'index'])->name('backend_Qa_Hub_Index');
            Route::post('/cycles', [PsfmQaHubController::class, 'storeCycle'])
                ->name('backend_Qa_Hub_Cycle_Store')
                ->middleware('adminVisitor');
            Route::post('/cycles/{cycle}/checks', [PsfmQaHubController::class, 'recordCheck'])
                ->name('backend_Qa_Hub_Check_Store')
                ->middleware('adminVisitor');
            Route::get('/cycles/{cycle}/export/{format}', [PsfmQaHubController::class, 'export'])
                ->name('backend_Qa_Hub_Export');
            Route::post('/cycles/{cycle}/notion-sync', [PsfmQaHubController::class, 'syncNotion'])
                ->name('backend_Qa_Hub_Notion_Sync')
                ->middleware('adminVisitor');
        });

        Route::group(['prefix' => 'multi-site-control'], function () {
            Route::get('/', [ManagedSiteController::class, 'index'])->name('backend_Multi_Site_Index');
            Route::get('/{site}', [ManagedSiteController::class, 'show'])->name('backend_Multi_Site_Show');
            Route::post('/{site}/update', [ManagedSiteController::class, 'update'])
                ->name('backend_Multi_Site_Update')
                ->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/{site}/check', [ManagedSiteController::class, 'check'])
                ->name('backend_Multi_Site_Check')
                ->middleware('adminVisitor');
        });

        Route::group(['prefix' => 'media-speed-health'], function () {
            Route::get('/', [MediaSpeedHealthController::class, 'index'])->name('backend_Media_Speed_Health_Index');
            Route::get('/export', [MediaSpeedHealthController::class, 'export'])->name('backend_Media_Speed_Health_Export');
            Route::post('/run-speed-scan', [MediaSpeedHealthController::class, 'runSpeedScan'])
                ->name('backend_Media_Speed_Health_Speed_Scan')
                ->middleware('adminVisitor');
            Route::post('/scan-missing-images', [MediaSpeedHealthController::class, 'scanMissingImages'])
                ->name('backend_Media_Speed_Health_Missing_Scan')
                ->middleware('adminVisitor');
            Route::post('/find-duplicates', [MediaSpeedHealthController::class, 'findDuplicates'])
                ->name('backend_Media_Speed_Health_Duplicates')
                ->middleware('adminVisitor');
            Route::post('/optimize-images', [MediaSpeedHealthController::class, 'optimizeImages'])
                ->name('backend_Media_Speed_Health_Optimize')
                ->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/issues/{issue}/update', [MediaSpeedHealthController::class, 'updateIssue'])
                ->name('backend_Media_Speed_Health_Issue_Update')
                ->middleware('adminVisitor');
            Route::post('/issues/{issue}/approve-cleanup', [MediaSpeedHealthController::class, 'approveCleanup'])
                ->name('backend_Media_Speed_Health_Approve_Cleanup')
                ->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/issues/{issue}/reject-cleanup', [MediaSpeedHealthController::class, 'rejectCleanup'])
                ->name('backend_Media_Speed_Health_Reject_Cleanup')
                ->middleware('adminVisitor');
        });

        Route::group(['prefix' => 'campaign-studio'], function () {
            Route::get('/', [CampaignStudioController::class, 'index'])->name('backend_Campaign_Studio_Index');
            Route::post('/test-connection', [CampaignStudioController::class, 'testConnection'])->name('backend_Campaign_Studio_Test_Connection')->middleware('adminVisitor');
            Route::post('/generate', [CampaignStudioController::class, 'generate'])->name('backend_Campaign_Studio_Generate');
        });

        Route::group(['prefix' => 'seo-automation'], function () {
            Route::get('/', [SeoAutomationController::class, 'index'])->name('backend_Seo_Automation_Index');
            Route::post('/settings', [SeoAutomationController::class, 'updateSettings'])->name('backend_Seo_Automation_Settings')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/enable-daily-drafts', [SeoAutomationController::class, 'enableDailyDrafts'])->name('backend_Seo_Automation_Enable_Daily_Drafts')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/daily-draft-cron-proof-check', [SeoAutomationController::class, 'recordDailyDraftCronProofCheck'])->name('backend_Seo_Automation_Daily_Draft_Cron_Proof_Check')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/topics', [SeoAutomationController::class, 'storeTopic'])->name('backend_Seo_Automation_Topics_Store')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/topics/ai-prefill', [SeoAutomationController::class, 'prefillTopicWithAi'])->name('backend_Seo_Automation_Topics_Ai_Prefill')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/topics/reload-seed', [SeoAutomationController::class, 'reloadTopicQueue'])->name('backend_Seo_Automation_Topics_Reload')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/programmatic-pages', [SeoAutomationController::class, 'storeProgrammaticPage'])->name('backend_Seo_Automation_Programmatic_Store')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/programmatic-pages/generate-safe-drafts', [SeoAutomationController::class, 'generateProgrammaticDrafts'])->name('backend_Seo_Automation_Programmatic_Drafts')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/generate-now', [SeoAutomationController::class, 'generateNow'])->name('backend_Seo_Automation_Generate_Now')->middleware('adminVisitor');
            Route::post('/generate-faqs', [SeoAutomationController::class, 'generateFaqs'])->name('backend_Seo_Automation_Generate_Faqs')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/ai-recommendations', [SeoAutomationController::class, 'refreshAiRecommendations'])->name('backend_Seo_Automation_Ai_Recommendations')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/english-seo-check', [SeoAutomationController::class, 'runEnglishSeoCheck'])->name('backend_Seo_Automation_English_Check')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/optimize-english-fields', [SeoAutomationController::class, 'optimizeEnglishFields'])->name('backend_Seo_Automation_English_Optimize')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/arabic-seo-check', [SeoAutomationController::class, 'runArabicSeoCheck'])->name('backend_Seo_Automation_Arabic_Check')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/auto-optimize-safe-issues', [SeoAutomationController::class, 'autoOptimizeSafeIssues'])->name('backend_Seo_Automation_Auto_Optimize')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/fix-duplicate-seo-names', [SeoAutomationController::class, 'fixDuplicateSeoNames'])->name('backend_Seo_Automation_Fix_Duplicate_Seo_Names')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/rebuild-sitemap', [SeoAutomationController::class, 'rebuildSitemap'])->name('backend_Seo_Automation_Rebuild_Sitemap')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/clear-cache', [SeoAutomationController::class, 'clearCache'])->name('backend_Seo_Automation_Clear_Cache')->middleware('adminVisitor', 'adminSuperadmin');
        });

        Route::group(['prefix' => 'website-health-agent'], function () {
            Route::get('/', [PsfmWebsiteHealthAgentController::class, 'index'])->name('backend_Website_Health_Agent_Index');
            Route::post('/run', [PsfmWebsiteHealthAgentController::class, 'run'])->name('backend_Website_Health_Agent_Run')->middleware('adminVisitor');
        });

        Route::group(['prefix' => 'digital-growth-intelligence'], function () {
            Route::get('/', [PsfmDigitalGrowthIntelligenceController::class, 'index'])->name('backend_Digital_Growth_Intelligence_Index');
            Route::post('/run', [PsfmDigitalGrowthIntelligenceController::class, 'run'])->name('backend_Digital_Growth_Intelligence_Run')->middleware('adminVisitor');
        });

        Route::group(['prefix' => 'ai-agents-hub'], function () {
            Route::get('/', [PsfmAiAgentsHubController::class, 'index'])->name('backend_Ai_Agents_Hub_Index');
            Route::post('/connections/{channel}', [PsfmAiAgentsHubController::class, 'updateConnection'])
                ->name('backend_Ai_Agents_Hub_Connection_Update')
                ->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/draft', [PsfmAiAgentsHubController::class, 'draft'])
                ->name('backend_Ai_Agents_Hub_Draft')
                ->middleware('adminVisitor');
        });

        Route::get('/whatsapp-agent', [PsfmAiAgentsHubController::class, 'index'])->name('backend_WhatsApp_Agent_Index');

        Route::group(['prefix' => 'copyright-monitor'], function () {
            Route::get('/', [CopyrightMonitorController::class, 'index'])->name('backend_Copyright_Monitor_Index');
            Route::post('/api/run', [CopyrightMonitorController::class, 'run'])
                ->name('backend_Copyright_Monitor_Run')
                ->middleware('adminVisitor');
            Route::post('/api/results', [CopyrightMonitorController::class, 'store'])
                ->name('backend_Copyright_Monitor_Store')
                ->middleware('adminVisitor');
            Route::get('/api/results', [CopyrightMonitorController::class, 'index'])->name('backend_Copyright_Monitor_List');
            Route::post('/api/results/{result}/status', [CopyrightMonitorController::class, 'updateStatus'])
                ->name('backend_Copyright_Monitor_Status')
                ->middleware('adminVisitor');
        });

        Route::group(['prefix' => 'leads'], function () {
            Route::get('/', [AdminLeadController::class, 'index'])->name('backend_Leads_Index');
            Route::get('/export', [AdminLeadController::class, 'export'])->name('backend_Leads_Export')->middleware('adminVisitor');
            Route::get('/view/{lead}', [AdminLeadController::class, 'view'])->name('backend_Leads_View');
            Route::post('/update/{lead}', [AdminLeadController::class, 'update'])->name('backend_Leads_Update')->middleware('adminVisitor');
            Route::post('/note/{lead}', [AdminLeadController::class, 'storeNote'])->name('backend_Leads_Store_Note')->middleware('adminVisitor');
            Route::post('/action/{lead}', [AdminLeadController::class, 'action'])->name('backend_Leads_Action')->middleware('adminVisitor');
            Route::post('/force-delete/{lead}', [AdminLeadController::class, 'forceDelete'])->name('backend_Leads_Force_Delete')->middleware('adminVisitor', 'adminSuperadmin');
        });

        Route::group(['prefix' => 'email-failures'], function () {
            Route::get('/', [EmailNotificationFailureController::class, 'index'])->name('backend_Email_Failures_Index');
            Route::post('/test', [EmailNotificationFailureController::class, 'test'])
                ->name('backend_Email_Failures_Test')
                ->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/clear-old', [EmailNotificationFailureController::class, 'clearOld'])
                ->name('backend_Email_Failures_Clear_Old')
                ->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/retry/{failure}', [EmailNotificationFailureController::class, 'retry'])
                ->name('backend_Email_Failures_Retry')
                ->middleware('adminVisitor', 'adminSuperadmin');
        });

        Route::group(['prefix' => 'vendor-registrations'], function () {
            Route::get('/', [AdminVendorRegistrationController::class, 'index'])->name('backend_Vendor_Registrations_Index');
            Route::get('/view/{vendorRegistration}', [AdminVendorRegistrationController::class, 'view'])->name('backend_Vendor_Registrations_View')->middleware('adminVisitor', 'adminSuperadmin');
            Route::match(['GET', 'POST'], '/status/{vendorRegistration}', [AdminVendorRegistrationController::class, 'status'])->name('backend_Vendor_Registrations_Status')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/sync-erp/{vendorRegistration}', [AdminVendorRegistrationController::class, 'syncToErp'])->name('backend_Vendor_Registrations_Sync_Erp')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/workflow/{vendorRegistration}', [AdminVendorRegistrationController::class, 'workflow'])->name('backend_Vendor_Registrations_Workflow')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/bulk-action', [AdminVendorRegistrationController::class, 'bulkAction'])->name('backend_Vendor_Registrations_Bulk_Action')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destory/{vendorRegistration}', [AdminVendorRegistrationController::class, 'destroy'])->name('backend_Vendor_Registrations_Destory')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destroy/{vendorRegistration}', [AdminVendorRegistrationController::class, 'destroy'])->name('backend_Vendor_Registrations_Destroy')->middleware('adminVisitor', 'adminSuperadmin');
        });

        Route::group(['prefix' => 'portal-requests'], function () {
            Route::get('/', [PortalRequestController::class, 'index'])->name('backend_Portal_Requests_Index');
            Route::get('/queue/{approvalRole}', [PortalRequestController::class, 'queue'])->name('backend_Portal_Requests_Queue');
            Route::get('/download/{portalRequest}', [PortalRequestDocumentController::class, 'admin'])->name('backend_Portal_Requests_Download');
            Route::post('/review/{portalRequest}', [PortalRequestController::class, 'update'])->name('backend_Portal_Requests_Update')->middleware('adminVisitor');
        });


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( BackendClientController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'clients'], function () {
            Route::get('/', [BackendClientController::class, 'backend_Client_Index'])->name('backend_Client_Index');
            Route::get('/active', [BackendClientController::class, 'backend_Client_Active'])->name('backend_Client_Active');
            Route::get('/pending', [BackendClientController::class, 'backend_Client_Pending'])->name('backend_Client_Pending');
            Route::get('/drafts', [BackendClientController::class, 'backend_Client_Drafts'])->name('backend_Client_Drafts');
            Route::get('/search', [BackendClientController::class, 'backend_Client_Search'])->name('backend_Client_Search');
            Route::get('/create', [BackendClientController::class, 'backend_Client_Create'])->name('backend_Client_Create');
            Route::post('/store', [BackendClientController::class, 'backend_Client_Store'])->name('backend_Client_Store')->middleware('adminVisitor');
            Route::get('/edit/{client}', [BackendClientController::class, 'backend_Client_Edit'])->name('backend_Client_Edit');
            Route::post('/update/{client}', [BackendClientController::class, 'backend_Client_Update'])->name('backend_Client_Update')->middleware('adminVisitor');
            Route::get('/status/{client}', [BackendClientController::class, 'backend_Client_Status'])->name('backend_Client_Status')->middleware('adminVisitor');
            Route::get('/destory/{client}', [BackendClientController::class, 'backend_Client_Destory'])->name('backend_Client_Destory')->middleware('adminVisitor');
            Route::post('/destroy-selected', [BackendClientController::class, 'backend_Client_Bulk_Delete'])->name('backend_Client_Bulk_Delete')->middleware('adminVisitor');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( BackendClientController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( JobApplyController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'job-apply'], function () {
            Route::get('/', [JobApplyController::class, 'backend_Job_Apply_Index'])->name('backend_Job_Apply_Index');
            Route::get('/active', [JobApplyController::class, 'backend_Job_Apply_Active'])->name('backend_Job_Apply_Active');
            Route::get('/pending', [JobApplyController::class, 'backend_Job_Apply_Pending'])->name('backend_Job_Apply_Pending');
            Route::get('/drafts', [JobApplyController::class, 'backend_Job_Apply_Drafts'])->name('backend_Job_Apply_Drafts');
            Route::get('/search', [JobApplyController::class, 'backend_Job_Apply_Search'])->name('backend_Job_Apply_Search');
            Route::get('/view/{applyJob}', [JobApplyController::class, 'backend_Job_Apply_View'])->name('backend_Job_Apply_View')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/status/{applyJob}', [JobApplyController::class, 'backend_Job_Apply_Status'])->name('backend_Job_Apply_Status')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/bulk-action', [JobApplyController::class, 'backend_Job_Apply_Bulk_Action'])->name('backend_Job_Apply_Bulk_Action')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destory/{applyJob}', [JobApplyController::class, 'backend_Job_Apply_Destory'])->name('backend_Job_Apply_Destory')->middleware('adminVisitor', 'adminSuperadmin');
        });
        Route::get('/job_apply/{path?}', function (Request $request, ?string $path = null) {
            $target = '/admin/dashboard/job-apply' . ($path ? '/' . trim($path, '/') : '');

            if ($request->getQueryString()) {
                $target .= '?' . $request->getQueryString();
            }

            return redirect($target, 301);
        })->where('path', '.*');
        Route::post('/job_apply/bulk-action', [JobApplyController::class, 'backend_Job_Apply_Bulk_Action'])->middleware('adminVisitor', 'adminSuperadmin');
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( JobApplyController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>

        Route::group(['prefix' => 'careers'], function () {
            Route::get('/', [CareerOpeningController::class, 'backend_Career_Index'])->name('backend_Career_Index');
            Route::get('/active', [CareerOpeningController::class, 'backend_Career_Active'])->name('backend_Career_Active');
            Route::get('/pending', [CareerOpeningController::class, 'backend_Career_Pending'])->name('backend_Career_Pending');
            Route::get('/drafts', [CareerOpeningController::class, 'backend_Career_Drafts'])->name('backend_Career_Drafts');
            Route::get('/search', [CareerOpeningController::class, 'backend_Career_Search'])->name('backend_Career_Search');
            Route::get('/create', [CareerOpeningController::class, 'backend_Career_Create'])->name('backend_Career_Create');
            Route::post('/store', [CareerOpeningController::class, 'backend_Career_Store'])->name('backend_Career_Store')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/edit/{career}', [CareerOpeningController::class, 'backend_Career_Edit'])->name('backend_Career_Edit')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update/{career}', [CareerOpeningController::class, 'backend_Career_Update'])->name('backend_Career_Update')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/status/{career}', [CareerOpeningController::class, 'backend_Career_Status'])->name('backend_Career_Status')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destory/{career}', [CareerOpeningController::class, 'backend_Career_Destory'])->name('backend_Career_Destory')->middleware('adminVisitor', 'adminSuperadmin');
        });


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminServicesController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'service'], function () {
            Route::get('/', [AdminServicesController::class, 'backend_Services_Index'])->name('backend_Services_Index');
            Route::get('/active', [AdminServicesController::class, 'backend_Services_Active'])->name('backend_Services_Active');
            Route::get('/pending', [AdminServicesController::class, 'backend_Services_Pending'])->name('backend_Services_Pending');
            Route::get('/drafts', [AdminServicesController::class, 'backend_Services_Drafts'])->name('backend_Services_Drafts');
            Route::get('/search', [AdminServicesController::class, 'backend_Services_Search'])->name('backend_Services_Search');
            Route::get('/create', [AdminServicesController::class, 'backend_Services_Create'])->name('backend_Services_Create');
            Route::post('/store', [AdminServicesController::class, 'backend_Services_Store'])->name('backend_Services_Store')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/edit/{service}', [AdminServicesController::class, 'backend_Services_Edit'])->name('backend_Services_Edit')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update/{service}', [AdminServicesController::class, 'backend_Services_Update'])->name('backend_Services_Update')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/status/{service}', [AdminServicesController::class, 'backend_Services_Status'])->name('backend_Services_Status')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destory/{service}', [AdminServicesController::class, 'backend_Services_Destory'])->name('backend_Services_Destory')->middleware('adminVisitor', 'adminSuperadmin');
        });
        Route::group(['prefix' => 'service-booking'], function () {
            Route::get('/', [AdminServicesController::class, 'backend_Service_Booking_Index'])->name('backend_Service_Booking_Index');
            Route::get('/active', [AdminServicesController::class, 'backend_Service_Booking_Active'])->name('backend_Service_Booking_Active');
            Route::get('/pending', [AdminServicesController::class, 'backend_Service_Booking_Pending'])->name('backend_Service_Booking_Pending');
            Route::get('/drafts', [AdminServicesController::class, 'backend_Service_Booking_Drafts'])->name('backend_Service_Booking_Drafts');
            Route::get('/search', [AdminServicesController::class, 'backend_Service_Booking_Search'])->name('backend_Service_Booking_Search');
            Route::get('/view/{serviceBooking}', [AdminServicesController::class, 'backend_Service_Booking_View'])->name('backend_Service_Booking_View')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/status/{serviceBooking}', [AdminServicesController::class, 'backend_Service_Booking_Status'])->name('backend_Service_Booking_Status')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/workflow/{serviceBooking}', [AdminServicesController::class, 'backend_Service_Booking_Workflow'])->name('backend_Service_Booking_Workflow')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/bulk-action', [AdminServicesController::class, 'backend_Service_Booking_Bulk_Action'])->name('backend_Service_Booking_Bulk_Action')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destory/{serviceBooking}', [AdminServicesController::class, 'backend_Service_Booking_Destory'])->name('backend_Service_Booking_Destory')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destroy/{serviceBooking}', [AdminServicesController::class, 'backend_Service_Booking_Destory'])->name('backend_Service_Booking_Destroy')->middleware('adminVisitor', 'adminSuperadmin');
          });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminServicesController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminBannersController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'banner'], function () {
            Route::get('/', [AdminBannersController::class, 'backend_Banners_Index'])->name('backend_Banners_Index');
            Route::get('/active', [AdminBannersController::class, 'backend_Banners_Active'])->name('backend_Banners_Active');
            Route::get('/pending', [AdminBannersController::class, 'backend_Banners_Pending'])->name('backend_Banners_Pending');
            Route::get('/drafts', [AdminBannersController::class, 'backend_Banners_Drafts'])->name('backend_Banners_Drafts');
            Route::get('/search', [AdminBannersController::class, 'backend_Banners_Search'])->name('backend_Banners_Search');
            Route::get('/create', [AdminBannersController::class, 'backend_Banners_Create'])->name('backend_Banners_Create');
            Route::post('/store', [AdminBannersController::class, 'backend_Banners_Store'])->name('backend_Banners_Store')->middleware('adminVisitor');
            Route::get('/edit/{banner}', [AdminBannersController::class, 'backend_Banners_Edit'])->name('backend_Banners_Edit');
            Route::post('/update/{banner}', [AdminBannersController::class, 'backend_Banners_Update'])->name('backend_Banners_Update')->middleware('adminVisitor');
            Route::get('/status/{banner}', [AdminBannersController::class, 'backend_Banners_Status'])->name('backend_Banners_Status')->middleware('adminVisitor');
            Route::get('/destory/{banner}', [AdminBannersController::class, 'backend_Banners_Destory'])->name('backend_Banners_Destory')->middleware('adminVisitor');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminBannersController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>

        Route::group(['prefix' => 'page-sections'], function () {
            Route::get('/', [AdminPageSectionController::class, 'index'])->name('backend_Page_Sections_Index');
            Route::get('/create', [AdminPageSectionController::class, 'create'])->name('backend_Page_Sections_Create');
            Route::post('/store', [AdminPageSectionController::class, 'store'])->name('backend_Page_Sections_Store')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/edit/{section}', [AdminPageSectionController::class, 'edit'])->name('backend_Page_Sections_Edit')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update/{section}', [AdminPageSectionController::class, 'update'])->name('backend_Page_Sections_Update')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/status/{section}', [AdminPageSectionController::class, 'status'])->name('backend_Page_Sections_Status')->middleware('adminVisitor', 'adminSuperadmin');
        });


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminBlogsController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'blogs'], function () {
            Route::get('/', [AdminBlogsController::class, 'backend_Blogs_Index'])->name('backend_Blogs_Index');
            Route::get('/active', [AdminBlogsController::class, 'backend_Blogs_Active'])->name('backend_Blogs_Active');
            Route::get('/pending', [AdminBlogsController::class, 'backend_Blogs_Pending'])->name('backend_Blogs_Pending');
            Route::get('/drafts', [AdminBlogsController::class, 'backend_Blogs_Drafts'])->name('backend_Blogs_Drafts');
            Route::get('/scheduled', [AdminBlogsController::class, 'backend_Blogs_Scheduled'])->name('backend_Blogs_Scheduled');
            Route::get('/search', [AdminBlogsController::class, 'backend_Blogs_Search'])->name('backend_Blogs_Search');
            Route::get('/create', [AdminBlogsController::class, 'backend_Blogs_Create'])->name('backend_Blogs_Create');
            Route::post('/store', [AdminBlogsController::class, 'backend_Blogs_Store'])->name('backend_Blogs_Store')->middleware('adminVisitor');
            Route::get('/edit/{blog}', [AdminBlogsController::class, 'backend_Blogs_Edit'])->name('backend_Blogs_Edit');
            Route::post('/update/{blog}', [AdminBlogsController::class, 'backend_Blogs_Update'])->name('backend_Blogs_Update')->middleware('adminVisitor');
            Route::post('/publish-now/{blog}', [AdminBlogsController::class, 'backend_Blogs_Publish_Now'])->name('backend_Blogs_Publish_Now')->middleware('adminVisitor');
            Route::get('/status/{blog}', [AdminBlogsController::class, 'backend_Blogs_Status'])->name('backend_Blogs_Status')->middleware('adminVisitor');
            Route::get('/destory/{blog}', [AdminBlogsController::class, 'backend_Blogs_Destory'])->name('backend_Blogs_Destory')->middleware('adminVisitor');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminBlogsController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminProjectController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'project'], function () {
            Route::get('/', [AdminProjectController::class, 'backend_Project_Index'])->name('backend_Project_Index');
            Route::get('/active', [AdminProjectController::class, 'backend_Project_Active'])->name('backend_Project_Active');
            Route::get('/pending', [AdminProjectController::class, 'backend_Project_Pending'])->name('backend_Project_Pending');
            Route::get('/drafts', [AdminProjectController::class, 'backend_Project_Drafts'])->name('backend_Project_Drafts');
            Route::get('/search', [AdminProjectController::class, 'backend_Project_Search'])->name('backend_Project_Search');
            Route::get('/create', [AdminProjectController::class, 'backend_Project_Create'])->name('backend_Project_Create');
            Route::post('/store', [AdminProjectController::class, 'backend_Project_Store'])->name('backend_Project_Store')->middleware('adminVisitor');
            Route::get('/edit/{project}', [AdminProjectController::class, 'backend_Project_Edit'])->name('backend_Project_Edit');
            Route::post('/update/{project}', [AdminProjectController::class, 'backend_Project_Update'])->name('backend_Project_Update')->middleware('adminVisitor');
            Route::get('/status/{project}', [AdminProjectController::class, 'backend_Project_Status'])->name('backend_Project_Status')->middleware('adminVisitor');
            Route::get('/destory/{project}', [AdminProjectController::class, 'backend_Project_Destory'])->name('backend_Project_Destory')->middleware('adminVisitor');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminProjectController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminReviewController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'review'], function () {
            Route::get('/', [AdminReviewController::class, 'backend_Review_Index'])->name('backend_Review_Index');
            Route::get('/active', [AdminReviewController::class, 'backend_Review_Active'])->name('backend_Review_Active');
            Route::get('/pending', [AdminReviewController::class, 'backend_Review_Pending'])->name('backend_Review_Pending');
            Route::get('/drafts', [AdminReviewController::class, 'backend_Review_Drafts'])->name('backend_Review_Drafts');
            Route::get('/search', [AdminReviewController::class, 'backend_Review_Search'])->name('backend_Review_Search');
            Route::get('/create', [AdminReviewController::class, 'backend_Review_Create'])->name('backend_Review_Create');
            Route::post('/store', [AdminReviewController::class, 'backend_Review_Store'])->name('backend_Review_Store')->middleware('adminVisitor');
            Route::get('/edit/{review}', [AdminReviewController::class, 'backend_Review_Edit'])->name('backend_Review_Edit');
            Route::post('/update/{review}', [AdminReviewController::class, 'backend_Review_Update'])->name('backend_Review_Update')->middleware('adminVisitor');
            Route::get('/status/{review}', [AdminReviewController::class, 'backend_Review_Status'])->name('backend_Review_Status')->middleware('adminVisitor');
            Route::get('/destory/{review}', [AdminReviewController::class, 'backend_Review_Destory'])->name('backend_Review_Destory')->middleware('adminVisitor');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminReviewController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminFaqController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'faq'], function () {
            Route::get('/', [AdminFaqController::class, 'backend_Faq_Index'])->name('backend_Faq_Index');
            Route::get('/active', [AdminFaqController::class, 'backend_Faq_Active'])->name('backend_Faq_Active');
            Route::get('/pending', [AdminFaqController::class, 'backend_Faq_Pending'])->name('backend_Faq_Pending');
            Route::get('/drafts', [AdminFaqController::class, 'backend_Faq_Drafts'])->name('backend_Faq_Drafts');
            Route::get('/search', [AdminFaqController::class, 'backend_Faq_Search'])->name('backend_Faq_Search');
            Route::get('/create', [AdminFaqController::class, 'backend_Faq_Create'])->name('backend_Faq_Create');
            Route::post('/store', [AdminFaqController::class, 'backend_Faq_Store'])->name('backend_Faq_Store')->middleware('adminVisitor');
            Route::get('/edit/{faq}', [AdminFaqController::class, 'backend_Faq_Edit'])->name('backend_Faq_Edit');
            Route::post('/update/{faq}', [AdminFaqController::class, 'backend_Faq_Update'])->name('backend_Faq_Update')->middleware('adminVisitor');
            Route::get('/status/{faq}', [AdminFaqController::class, 'backend_Faq_Status'])->name('backend_Faq_Status')->middleware('adminVisitor');
            Route::get('/destory/{faq}', [AdminFaqController::class, 'backend_Faq_Destory'])->name('backend_Faq_Destory')->middleware('adminVisitor');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminFaqController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminBankController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'bank'], function () {
            Route::get('/', [AdminBankController::class, 'backend_Bank_Index'])->name('backend_Bank_Index');
            Route::get('/active', [AdminBankController::class, 'backend_Bank_Active'])->name('backend_Bank_Active');
            Route::get('/pending', [AdminBankController::class, 'backend_Bank_Pending'])->name('backend_Bank_Pending');
            Route::get('/drafts', [AdminBankController::class, 'backend_Bank_Drafts'])->name('backend_Bank_Drafts');
            Route::get('/search', [AdminBankController::class, 'backend_Bank_Search'])->name('backend_Bank_Search');
            Route::get('/create', [AdminBankController::class, 'backend_Bank_Create'])->name('backend_Bank_Create');
            Route::post('/store', [AdminBankController::class, 'backend_Bank_Store'])->name('backend_Bank_Store')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/edit/{bank}', [AdminBankController::class, 'backend_Bank_Edit'])->name('backend_Bank_Edit')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update/{bank}', [AdminBankController::class, 'backend_Bank_Update'])->name('backend_Bank_Update')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/status/{bank}', [AdminBankController::class, 'backend_Bank_Status'])->name('backend_Bank_Status')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destory/{bank}', [AdminBankController::class, 'backend_Bank_Destory'])->name('backend_Bank_Destory')->middleware('adminVisitor', 'adminSuperadmin');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminBankController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminCountryController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'country'], function () {
            Route::get('/', [AdminCountryController::class, 'backend_Country_Index'])->name('backend_Country_Index');
            Route::get('/active', [AdminCountryController::class, 'backend_Country_Active'])->name('backend_Country_Active');
            Route::get('/pending', [AdminCountryController::class, 'backend_Country_Pending'])->name('backend_Country_Pending');
            Route::get('/drafts', [AdminCountryController::class, 'backend_Country_Drafts'])->name('backend_Country_Drafts');
            Route::get('/search', [AdminCountryController::class, 'backend_Country_Search'])->name('backend_Country_Search');
            Route::get('/create', [AdminCountryController::class, 'backend_Country_Create'])->name('backend_Country_Create');
            Route::post('/store', [AdminCountryController::class, 'backend_Country_Store'])->name('backend_Country_Store')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/edit/{country}', [AdminCountryController::class, 'backend_Country_Edit'])->name('backend_Country_Edit')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update/{country}', [AdminCountryController::class, 'backend_Country_Update'])->name('backend_Country_Update')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/status/{country}', [AdminCountryController::class, 'backend_Country_Status'])->name('backend_Country_Status')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destory/{country}', [AdminCountryController::class, 'backend_Country_Destory'])->name('backend_Country_Destory')->middleware('adminVisitor', 'adminSuperadmin');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminCountryController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminContactController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'contacts'], function () {
            Route::get('/', [AdminContactController::class, 'backend_Contact_Index'])->name('backend_Contact_Index');
            Route::get('/view/{contact}', [AdminContactController::class, 'backend_Contact_View'])->name('backend_Contact_View')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/status/{contact}', [AdminContactController::class, 'backend_Contact_Status'])->name('backend_Contact_Status')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update', [AdminContactController::class, 'backend_Contact_Update'])->name('backend_Contact_Update')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/bulk-action', [AdminContactController::class, 'backend_Contact_Bulk_Action'])->name('backend_Contact_Bulk_Action')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destory/{contact}', [AdminContactController::class, 'backend_Contact_Destory'])->name('backend_Contact_Destory')->middleware('adminVisitor', 'adminSuperadmin');
            Route::get('/destroy/{contact}', [AdminContactController::class, 'backend_Contact_Destory'])->name('backend_Contact_Destroy')->middleware('adminVisitor', 'adminSuperadmin');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminContactController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminCurrencyController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'currency'], function () {
            Route::get('/', [AdminCurrencyController::class, 'backend_Currency_Index'])->name('backend_Currency_Index');
            Route::post('/update', [AdminCurrencyController::class, 'backend_Currency_Update'])->name('backend_Currency_Update')->middleware('adminVisitor', 'adminSuperadmin');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminCurrencyController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminTaxController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'tax'], function () {
            Route::get('/', [AdminTaxController::class, 'backend_Tax_Index'])->name('backend_Tax_Index');
            Route::post('/update', [AdminTaxController::class, 'backend_Tax_Update'])->name('backend_Tax_Update')->middleware('adminVisitor', 'adminSuperadmin');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminTaxController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( WebsiteAboutController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'about'], function () {
            Route::get('/', [WebsiteAboutController::class, 'Website_About_Index'])->name('Website_About_Index');
            Route::get('/edit', [WebsiteAboutController::class, 'Website_About_Edit'])->name('Website_About_Edit')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update', [WebsiteAboutController::class, 'Website_About_Update'])->name('Website_About_Update')->middleware('adminVisitor', 'adminSuperadmin');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( WebsiteAboutController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( WebsitePrivacyPolicyController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'privacy-policy'], function () {
            Route::get('/', [WebsitePrivacyPolicyController::class, 'Website_PrivacyPolicy_Index'])->name('Website_PrivacyPolicy_Index');
            Route::get('/edit', [WebsitePrivacyPolicyController::class, 'Website_PrivacyPolicy_Edit'])->name('Website_PrivacyPolicy_Edit')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update', [WebsitePrivacyPolicyController::class, 'Website_PrivacyPolicy_Update'])->name('Website_PrivacyPolicy_Update')->middleware('adminVisitor', 'adminSuperadmin');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( WebsitePrivacyPolicyController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( WebsitePaymentPolicyController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'payment-policy'], function () {
            Route::get('/', [WebsitePaymentPolicyController::class, 'Website_PaymentPolicy_Index'])->name('Website_PaymentPolicy_Index');
            Route::get('/edit', [WebsitePaymentPolicyController::class, 'Website_PaymentPolicy_Edit'])->name('Website_PaymentPolicy_Edit');
            Route::post('/update', [WebsitePaymentPolicyController::class, 'Website_PaymentPolicy_Update'])->name('Website_PaymentPolicy_Update')->middleware('adminVisitor');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( WebsitePaymentPolicyController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( WebsiteTermsConditionController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'terms-conditions'], function () {
            Route::get('/', [WebsiteTermsConditionController::class, 'Website_TermsCondition_Index'])->name('Website_TermsCondition_Index');
            Route::get('/edit', [WebsiteTermsConditionController::class, 'Website_TermsCondition_Edit'])->name('Website_TermsCondition_Edit')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update', [WebsiteTermsConditionController::class, 'Website_TermsCondition_Update'])->name('Website_TermsCondition_Update')->middleware('adminVisitor', 'adminSuperadmin');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( WebsiteTermsConditionController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminWebsiteInfoController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'website-info'], function () {
            Route::get('/', [AdminWebsiteInfoController::class, 'backend_Website_Info_Index'])->name('backend_Website_Info_Index');
            Route::post('/update', [AdminWebsiteInfoController::class, 'backend_Website_Info_Update'])->name('backend_Website_Info_Update')->middleware('adminVisitor', 'adminSuperadmin');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminWebsiteInfoController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        #=====>[ThemeWorlds]===>=>{ARI}===>(AdminAdminController)==> # [{( START )}] <== BACKEND ==>
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        Route::group(['middleware' => 'adminVisitor'], function () {
            Route::group(['prefix' => 'admins'], function () {
                Route::get('/', [AdminAdminController::class, 'backend_Admins_Index'])->name('backend_Admins_Index');
                Route::get('/active', [AdminAdminController::class, 'backend_Admins_Active'])->name('backend_Admins_Active');
                Route::get('/pending', [AdminAdminController::class, 'backend_Admins_Pending'])->name('backend_Admins_Pending');
                Route::get('/drafts', [AdminAdminController::class, 'backend_Admins_Drafts'])->name('backend_Admins_Drafts');
                Route::get('/search', [AdminAdminController::class, 'backend_Admins_Search'])->name('backend_Admins_Search');
                Route::get('/create', [AdminAdminController::class, 'backend_Admins_Create'])->name('backend_Admins_Create')->middleware('adminVisitor');
                Route::post('/store', [AdminAdminController::class, 'backend_Admins_Store'])->name('backend_Admins_Store')->middleware('adminVisitor');
                Route::get('/edit/{admin}', [AdminAdminController::class, 'backend_Admins_Edit'])->name('backend_Admins_Edit')->middleware('adminVisitor');

                Route::get('/auth-update', [AdminAdminController::class, 'backend_Auth_Admins_Edit'])->name('backend_Auth_Admins_Edit')->middleware('adminVisitor');
                Route::post('/auth-update', [AdminAdminController::class, 'backend_Auth_Admins_Update'])->name('backend_Auth_Admins_Update')->middleware('adminVisitor');

                Route::post('/update/{admin}', [AdminAdminController::class, 'backend_Admins_Update'])->name('backend_Admins_Update')->middleware('adminVisitor');
                Route::get('/status/{admin}', [AdminAdminController::class, 'backend_Admins_Status'])->name('backend_Admins_Status')->middleware('adminVisitor');
                Route::get('/destory/{admin}', [AdminAdminController::class, 'backend_Admins_Destory'])->name('backend_Admins_Destory')->middleware('adminVisitor');
            });
        });
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        #=====>[ThemeWorlds]===>=>{ARI}===>(AdminAdminController )==> # [{( END )}] <== BACKEND ==>
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>


        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        #=====>[ThemeWorlds]===>=>{ARI}===>(AdminUserController)==> # [{( START )}] <== BACKEND ==>
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        Route::group(['prefix' => 'users'], function () {
            Route::get('/', [AdminUserController::class, 'backend_Users_Index'])->name('backend_Users_Index');
            Route::get('/active', [AdminUserController::class, 'backend_Users_Active'])->name('backend_Users_Active');
            Route::get('/pending', [AdminUserController::class, 'backend_Users_Pending'])->name('backend_Users_Pending');
            Route::get('/drafts', [AdminUserController::class, 'backend_Users_Drafts'])->name('backend_Users_Drafts');
            Route::get('/search', [AdminUserController::class, 'backend_Users_Search'])->name('backend_Users_Search');
            Route::get('/create', [AdminUserController::class, 'backend_Users_Create'])->name('backend_Users_Create');
            Route::post('/store', [AdminUserController::class, 'backend_Users_Store'])->name('backend_Users_Store')->middleware('adminVisitor');
            Route::get('/edit/{user}', [AdminUserController::class, 'backend_Users_Edit'])->name('backend_Users_Edit')->middleware('adminVisitor');
            Route::post('/update/{user}', [AdminUserController::class, 'backend_Users_Update'])->name('backend_Users_Update')->middleware('adminVisitor');
            Route::post('/send-portal-invite/{user}', [AdminUserController::class, 'backend_Users_Send_Portal_Invite'])->name('backend_Users_Send_Portal_Invite')->middleware('adminVisitor');
            Route::match(['GET', 'POST'], '/status/{user}', [AdminUserController::class, 'backend_Users_Status'])->name('backend_Users_Status')->middleware('adminVisitor');
            Route::match(['GET', 'POST'], '/destory/{user}', [AdminUserController::class, 'backend_Users_Destory'])->name('backend_Users_Destory')->middleware('adminVisitor');
        });
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        #=====>[ThemeWorlds]===>=>{ARI}===>(AdminUserController )==> # [{( END )}] <== BACKEND ==>
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>


        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminTeamsController)==> # [{( START )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        Route::group(['prefix' => 'teams'], function () {
            Route::get('/', [AdminTeamsController::class, 'backend_Teams_Index'])->name('backend_Teams_Index');
            Route::get('/active', [AdminTeamsController::class, 'backend_Teams_Active'])->name('backend_Teams_Active');
            Route::get('/pending', [AdminTeamsController::class, 'backend_Teams_Pending'])->name('backend_Teams_Pending');
            Route::get('/drafts', [AdminTeamsController::class, 'backend_Teams_Drafts'])->name('backend_Teams_Drafts');
            Route::get('/search', [AdminTeamsController::class, 'backend_Teams_Search'])->name('backend_Teams_Search');
            Route::get('/create', [AdminTeamsController::class, 'backend_Teams_Create'])->name('backend_Teams_Create');
            Route::post('/store', [AdminTeamsController::class, 'backend_Teams_Store'])->name('backend_Teams_Store')->middleware('adminVisitor');
            Route::get('/edit/{team}', [AdminTeamsController::class, 'backend_Teams_Edit'])->name('backend_Teams_Edit');
            Route::post('/update/{team}', [AdminTeamsController::class, 'backend_Teams_Update'])->name('backend_Teams_Update')->middleware('adminVisitor');
            Route::get('/status/{team}', [AdminTeamsController::class, 'backend_Teams_Status'])->name('backend_Teams_Status')->middleware('adminVisitor');
            Route::get('/destory/{team}', [AdminTeamsController::class, 'backend_Teams_Destory'])->name('backend_Teams_Destory')->middleware('adminVisitor');
        });
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>
        #=====>[ISHA]===>=>{ARI}===>( AdminTeamsController )==> # [{( END )}] <== BACKEND ==>
        # ===========>> =========>>> ===========>>>> ============>>>>> ===========<>


        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        #=====>[ThemeWorlds]===>=>{ARI}===>(AdminVisitorViewController )==> # [{( END )}] <== BACKEND ==>
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        Route::group(['prefix' => 'website-visitor'], function () {
            Route::get('/ip-address', [AdminVisitorViewController::class, 'backend_Website_Visitor'])->name('backend_Website_Visitor');
        });
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        #=====>[ThemeWorlds]===>=>{ARI}===>(AdminVisitorViewController )==> # [{( END )}] <== BACKEND ==>
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>


        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        #=====>[ThemeWorlds]===>=>{ARI}===>(AdminWebsiteSEOController)==> # [{( START )}] <== BACKEND ==>
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        Route::group(['prefix' => 'seo'], function () {
            Route::get('/', [AdminWebsiteSEOController::class, 'backend_Seo_Index'])->name('backend_Seo_Index');
            Route::get('/edit', [AdminWebsiteSEOController::class, 'backend_Seo_Edit'])->name('backend_Seo_Edit')->middleware('adminVisitor', 'adminSuperadmin');
            Route::post('/update', [AdminWebsiteSEOController::class, 'backend_Seo_Update'])->name('backend_Seo_Update')->middleware('adminVisitor', 'adminSuperadmin');
        });
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
        #=====>[ThemeWorlds]===>=>{ARI}===>(AdminWebsiteSEOController )==> # [{( END )}] <== BACKEND ==>
        #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>


        #=====>[ThemeWorlds]==================>=>{ARI}======> # [{( = )}] <== BACKEND ==>
        #=====>[ThemeWorlds]==================>=>{ARI}===>( Admin settings  )==> # [{( END )}] <== BACKEND ==>
        #=====>[ThemeWorlds]==================>=>{ARI}======> # [{( = )}] <== BACKEND ==>
        Route::group(['prefix' => 'settings'], function () {

            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
            #=====>[ThemeWorlds]===>=>{ARI}===>( AdminAppreanceController )==> # [{( START )}] <== BACKEND ==>
            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
            Route::group(['prefix' => 'theme-options'], function () {
                Route::get('/', [AdminAppreanceController::class, 'backend_Settings_Logo'])->name('backend_Settings_Logo');
                Route::post('/update', [AdminAppreanceController::class, 'backend_Settings_Logo_Update'])->name('backend_Settings_Logo_Update')->middleware('adminVisitor', 'adminSuperadmin');
            });
            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
            #=====>[ThemeWorlds]===>=>{ARI}===>( AdminAppreanceController  )==> # [{( END )}] <== BACKEND ==>
            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>


            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
            #=====>[ThemeWorlds]===>=>{ARI}===>( SettingsSitemapController )==> # [{( START )}] <== BACKEND ==>
            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
            Route::group(['prefix' => 'sitemap'], function () {
                Route::get('/', [SettingsSitemapController::class, 'admin_Settings_Sitemap'])->name('admin_Settings_Sitemap');
                Route::get('/update', [SettingsSitemapController::class, 'admin_Settings_Sitemap_Generate'])->name('admin_Settings_Sitemap_Generate')->middleware('adminVisitor', 'adminSuperadmin');
            });
            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
            #=====>[ThemeWorlds]===>=>{ARI}===>( SettingsSitemapController  )==> # [{( END )}] <== BACKEND ==>
            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>


            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
            #=====>[ThemeWorlds]===>=>{ARI}===>( SettingsCacheController )==> # [{( START )}] <== BACKEND ==>
            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
            Route::group(['prefix' => 'cache'], function () {
                Route::get('/', [SettingsCacheController::class, 'admin_Settings_Cache'])->name('admin_Settings_Cache');
                Route::get('/config-clear', [SettingsCacheController::class, 'admin_Settings_ConfigClear'])->name('admin_Settings_ConfigClear')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/cache-clear', [SettingsCacheController::class, 'admin_Settings_CacheClear'])->name('admin_Settings_CacheClear')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/route-clear', [SettingsCacheController::class, 'admin_Settings_RouteClear'])->name('admin_Settings_RouteClear')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/view-clear', [SettingsCacheController::class, 'admin_Settings_ViewClear'])->name('admin_Settings_ViewClear')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/event-clear', [SettingsCacheController::class, 'admin_Settings_EventClear'])->name('admin_Settings_EventClear')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/optimize-clear', [SettingsCacheController::class, 'admin_Settings_OptimizeClear'])->name('admin_Settings_OptimizeClear')->middleware('adminVisitor', 'adminSuperadmin');

                Route::get('/config-cache', [SettingsCacheController::class, 'admin_Settings_ConfigCache'])->name('admin_Settings_ConfigCache')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/cache-cache', [SettingsCacheController::class, 'admin_Settings_CacheCache'])->name('admin_Settings_CacheCache')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/route-cache', [SettingsCacheController::class, 'admin_Settings_RouteCache'])->name('admin_Settings_RouteCache')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/view-cache', [SettingsCacheController::class, 'admin_Settings_ViewCache'])->name('admin_Settings_ViewCache')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/event-cache', [SettingsCacheController::class, 'admin_Settings_EventCache'])->name('admin_Settings_EventCache')->middleware('adminVisitor', 'adminSuperadmin');
                Route::get('/optimize', [SettingsCacheController::class, 'admin_Settings_Optimize'])->name('admin_Settings_Optimize')->middleware('adminVisitor', 'adminSuperadmin');
            });
            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>
            #=====>[ThemeWorlds]===>=>{ARI}===>( SettingsCacheController  )==> # [{( END )}] <== BACKEND ==>
            #=====>[ThemeWorlds]=================>=>{ARI}======> # [{( = )}] ==>

        });
        #=====>[ThemeWorlds]==================>=>{ARI}======> # [{( = )}] <== BACKEND ==>
        #=====>[ThemeWorlds]==================>=>{ARI}===>( Admin settings  )==> # [{( END )}] <== BACKEND ==>
        #=====>[ThemeWorlds]==================>=>{ARI}======> # [{( = )}] <== BACKEND ==>
    });
});
// });

require __DIR__ . '/auth.php';
