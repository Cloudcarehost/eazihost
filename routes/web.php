<?php

use App\Http\Controllers\KbController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HostingController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PlanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HostingPageController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\EmailTemplateSharedSectionController;
use App\Http\Controllers\SiteMediaController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ContentFeedbackController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PromotionTrackingController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\LeadAttachmentController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadMessageController;
use App\Http\Controllers\LeadQuotationController;
use App\Http\Controllers\LeadReportController;
use App\Http\Controllers\LeadWhatsAppWebhookController;
use App\Http\Controllers\LeadWhmcsController;
use App\Http\Controllers\LeadWorkflowController;
use App\Http\Controllers\ContentMediaController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [HostingController::class, 'userHome'])->name('user.home');

Route::get('/terms-of-service', function () {
    return view('user.terms');
})->name('terms');

Route::get('/privacy-policy', function () {
    return view('user.privacy-policy');
})->name('privacy.policy');

Route::get('/sitemap', function () {
    return view('user.sitemap');
})->name('sitemap');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.xml');
Route::get('/robots.txt', function () {
    // The global SearchEngineIndexing middleware serves this per request host.
    return response('', 404);
})->name('robots');

Route::get('/contact', function () {
    return view('user.contact');
})->name('contact');

// Currency API Routes
Route::get('/api/currencies', function () {
    return response()->json([
        ['code' => 'USD', 'symbol' => '$', 'name' => 'US Dollar'],
        ['code' => 'EUR', 'symbol' => '€', 'name' => 'Euro'],
        // ['code' => 'GBP', 'symbol' => '£', 'name' => 'British Pound'],
        // ['code' => 'CAD', 'symbol' => 'C$', 'name' => 'Canadian Dollar'],
        ['code' => 'AUD', 'symbol' => 'A$', 'name' => 'Australian Dollar'],
        ['code' => 'INR', 'symbol' => '₹', 'name' => 'Indian Rupee'],
        ['code' => 'AED', 'symbol' => 'AED', 'name' => 'UAE Dirham'],
    ]);
})->name('api.currencies');

Route::get('/api/currency/current', function () {
    $currency = session('currency', 'USD');
    $currencies = [
        'USD' => ['code' => 'USD', 'symbol' => '$', 'name' => 'US Dollar'],
        'EUR' => ['code' => 'EUR', 'symbol' => '€', 'name' => 'Euro'],
        // 'GBP' => ['code' => 'GBP', 'symbol' => '£', 'name' => 'British Pound'],
        // 'CAD' => ['code' => 'CAD', 'symbol' => 'C$', 'name' => 'Canadian Dollar'],
        'AUD' => ['code' => 'AUD', 'symbol' => 'A$', 'name' => 'Australian Dollar'],
        'INR' => ['code' => 'INR', 'symbol' => '₹', 'name' => 'Indian Rupee'],
        'AED' => ['code' => 'AED', 'symbol' => 'AED', 'name' => 'UAE Dirham'],
    ];

    return response()->json($currencies[$currency] ?? $currencies['USD']);
})->name('api.currency.current');

Route::post('/api/currency/set', function (Illuminate\Http\Request $request) {
    $request->validate(['code' => 'required|string|in:USD,EUR,GBP,CAD,AUD,INR,AED']);

    session(['currency' => $request->code]);

    return response()->json([
        'success' => true,
        'message' => 'Currency updated successfully',
        'currency' => $request->code
    ]);
})->name('api.currency.set');

// Hosting Routes
Route::get('/shared-hosting', fn (HostingPageController $controller) => $controller->show('shared'))->name('hosting.shared');
Route::get('/managed-wordpress-hosting', fn (HostingPageController $controller) => $controller->show('wordpress'))->name('hosting.wordpress');
Route::get('/woocommerce-hosting', fn (HostingPageController $controller) => $controller->show('woocommerce'))->name('hosting.woocommerce');
Route::get('/vps-hosting', fn (HostingPageController $controller) => $controller->show('vps'))->name('hosting.vps');
Route::get('/cloud-hosting', fn (HostingPageController $controller) => $controller->show('cloud'))->name('hosting.cloud');
Route::get('/dedicated-server', fn (HostingPageController $controller) => $controller->show('dedicated'))->name('hosting.dedicated');
Route::get('/nodejs-hosting', fn (HostingPageController $controller) => $controller->show('nodejs'))->name('hosting.nodejs');
Route::get('/reseller-hosting', fn (HostingPageController $controller) => $controller->show('reseller'))->name('hosting.reseller');
Route::get('/compare-hosting', [HostingController::class, 'compare'])->name('hosting.compare');
Route::get('/ai-website-builder', function (\App\Services\PlanCollectionService $plans) {
    $planData = $plans->get(config('services.ai_builder.collection_slug', 'wordpress-hosting'), session('currency'));
    return view('user.ai-builder', compact('planData'));
})->name('ai-builder');

// Legacy Hosting Redirects
Route::redirect('/hosting/shared', '/shared-hosting', 301);
Route::redirect('/hosting/wordpress', '/managed-wordpress-hosting', 301);
Route::redirect('/wordpress-hosting', '/managed-wordpress-hosting', 301);
Route::redirect('/hosting/woo-commerce', '/woocommerce-hosting', 301);
Route::redirect('/hosting/vps', '/vps-hosting', 301);
Route::redirect('/hosting/dedicated', '/dedicated-server', 301);
Route::redirect('/hosting/nodejs', '/nodejs-hosting', 301);
Route::redirect('/hosting/reseller', '/reseller-hosting', 301);
Route::redirect('/hosting/compare', '/compare-hosting', 301);

Route::prefix('hosting')->group(function () {
    Route::get('/', [HostingController::class, 'index'])->name('hosting.index');
    Route::get('/checkout/{plan}', [HostingController::class, 'checkout'])->name('hosting.checkout');
    Route::post('/process', [HostingController::class, 'process'])->name('hosting.process');
});

Route::get('/guides', function () {
    return view('user.guides');
})->name('guides');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::put('/admin/plans', [AdminController::class, 'updatePlans'])->name('admin.plans.update');
    Route::get('/get-plans-data', [PlanController::class, 'getPlansData'])->name('plans.getPlansData');

    // Lead CRM screens and their JSON endpoints.
    Route::prefix('admin/leads')->name('admin.leads.')->group(function () {
        Route::get('/dashboard', [LeadController::class, 'dashboard'])->name('dashboard');
        Route::get('/duplicates', [LeadController::class, 'duplicates'])->name('duplicates');
        Route::get('/reports/data', [LeadReportController::class, 'index'])->name('reports.data');
        Route::get('/reports', [LeadReportController::class, 'manage'])->name('reports.index');
        Route::get('/workflows', [LeadWorkflowController::class, 'index'])->name('workflows.index');
        Route::post('/workflows', [LeadWorkflowController::class, 'store'])->name('workflows.store');
        Route::put('/workflows/{workflow}', [LeadWorkflowController::class, 'update'])->name('workflows.update');
        Route::post('/workflows/{workflow}/toggle', [LeadWorkflowController::class, 'toggle'])->name('workflows.toggle');
        Route::get('/data', [LeadController::class, 'index'])->name('data');
        Route::get('/create', [LeadController::class, 'create'])->name('create');
        Route::get('/', [LeadController::class, 'manage'])->name('index');
        Route::post('/', [LeadController::class, 'store'])->name('store');
        Route::get('/{lead}/manage', [LeadController::class, 'detail'])->name('manage');
        Route::get('/{lead}/edit', [LeadController::class, 'edit'])->name('edit');
        Route::get('/{lead}', [LeadController::class, 'show'])->name('show');
        Route::match(['put', 'patch'], '/{lead}', [LeadController::class, 'update'])->name('update');
        Route::post('/{lead}/activities', [LeadController::class, 'storeActivity'])->name('activities.store');
        Route::post('/{lead}/follow-ups', [LeadController::class, 'storeFollowUp'])->name('follow-ups.store');
        Route::post('/follow-ups/{followUp}/complete', [LeadController::class, 'completeFollowUp'])->name('follow-ups.complete');
        Route::post('/follow-ups/{followUp}/cancel', [LeadController::class, 'cancelFollowUp'])->name('follow-ups.cancel');
        Route::post('/{lead}/messages/preview', [LeadMessageController::class, 'preview'])->name('messages.preview');
        Route::post('/{lead}/messages', [LeadMessageController::class, 'store'])->name('messages.store');
        Route::patch('/{lead}/messages/{message}', [LeadMessageController::class, 'update'])->name('messages.update');
        Route::delete('/{lead}/messages/{message}', [LeadMessageController::class, 'destroy'])->name('messages.destroy');
        Route::get('/{lead}/quotations', [LeadQuotationController::class, 'index'])->name('quotations.index');
        Route::post('/{lead}/quotations', [LeadQuotationController::class, 'store'])->name('quotations.store');
        Route::post('/{lead}/whmcs/link', [LeadWhmcsController::class, 'link'])->name('whmcs.link');
        Route::post('/{lead}/whmcs/sync', [LeadWhmcsController::class, 'sync'])->name('whmcs.sync');
        Route::get('/quotations/{quotation}', [LeadQuotationController::class, 'show'])->name('quotations.show');
        Route::match(['put', 'patch'], '/quotations/{quotation}', [LeadQuotationController::class, 'update'])->name('quotations.update');
        Route::post('/quotations/{quotation}/send', [LeadQuotationController::class, 'send'])->name('quotations.send');
        Route::post('/quotations/{quotation}/status', [LeadQuotationController::class, 'status'])->name('quotations.status');
        Route::post('/{lead}/attachments', [LeadAttachmentController::class, 'store'])->name('attachments.store');
        Route::get('/{lead}/attachments/{attachment}', [LeadAttachmentController::class, 'download'])->name('attachments.download');
        Route::delete('/{lead}/attachments/{attachment}', [LeadAttachmentController::class, 'destroy'])->name('attachments.destroy');
    });

    // Site image management backend. The UI uses stable keys such as
    // shared-hosting.hero.primary rather than hardcoded filenames.
    Route::prefix('admin/images')->name('admin.images.')->group(function () {
        Route::get('/', [SiteMediaController::class, 'manage'])->name('index');
        Route::get('/data', [SiteMediaController::class, 'index'])->name('data');
        Route::post('/{mediaKey}', [SiteMediaController::class, 'update'])->name('update');
        Route::delete('/{mediaKey}', [SiteMediaController::class, 'destroy'])->name('destroy');
    });

    Route::resource('admin/promotions', PromotionController::class)->except(['show', 'create'])->names('admin.promotions');
    Route::get('admin/content-media', [ContentMediaController::class, 'index'])->name('admin.content-media.index');

    // Email template backend APIs. The admin UI will consume these routes.
    Route::prefix('admin/email-templates')->name('admin.email-templates.')->group(function () {
        Route::get('/', [EmailTemplateController::class, 'manage'])->name('index');
        Route::get('/create', [EmailTemplateController::class, 'create'])->name('create');
        Route::get('/data', [EmailTemplateController::class, 'index'])->name('data');
        Route::get('/options', [EmailTemplateController::class, 'options'])->name('options');
        Route::post('/', [EmailTemplateController::class, 'store'])->name('store');
        Route::patch('/{emailTemplate}/status', [EmailTemplateController::class, 'status'])->name('status');
        Route::post('/{emailTemplate}/render', [EmailTemplateController::class, 'render'])->name('render');
        Route::post('/{emailTemplate}/restore', [EmailTemplateController::class, 'restore'])->name('restore');
        Route::get('/{emailTemplate}/edit', [EmailTemplateController::class, 'edit'])->name('edit');
        Route::get('/{emailTemplate}', [EmailTemplateController::class, 'show'])->name('show');
        Route::match(['put', 'patch'], '/{emailTemplate}', [EmailTemplateController::class, 'update'])->name('update');
        Route::delete('/{emailTemplate}', [EmailTemplateController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/email-template-shared-sections')->name('admin.email-template-shared-sections.')->group(function () {
        Route::get('/', [EmailTemplateSharedSectionController::class, 'index'])->name('index');
        Route::post('/', [EmailTemplateSharedSectionController::class, 'store'])->name('store');
        Route::post('/{sharedSection}/restore', [EmailTemplateSharedSectionController::class, 'restore'])->name('restore');
        Route::get('/{sharedSection}', [EmailTemplateSharedSectionController::class, 'show'])->name('show');
        Route::match(['put', 'patch'], '/{sharedSection}', [EmailTemplateSharedSectionController::class, 'update'])->name('update');
        Route::delete('/{sharedSection}', [EmailTemplateSharedSectionController::class, 'destroy'])->name('destroy');
    });

    // Blog Routes
    Route::prefix('blogs')->group(function () {
        Route::get('/create', [BlogController::class, 'create'])->name('blogs.create');
        Route::post('/', [BlogController::class, 'store'])->name('blogs.store');
        Route::get('/{slug}', [BlogController::class, 'show'])->name('blogs.show');
        Route::get('/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
        Route::put('/{blog}', [BlogController::class, 'update'])->name('blogs.update');
        Route::delete('/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');
    });

    // Category & Tag Routes
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('tags', TagController::class)->except(['show']);
});

Route::get('/webhooks/whatsapp', [LeadWhatsAppWebhookController::class, 'verify'])->name('webhooks.whatsapp.verify');
Route::post('/webhooks/whatsapp', [LeadWhatsAppWebhookController::class, 'receive'])->name('webhooks.whatsapp.receive');
Route::get('/quotes/{token}', [LeadQuotationController::class, 'publicShow'])->where('token', '[A-Za-z0-9]{64}')->name('quotes.public');

// get plans
Route::post('/getplansdata', [PlanController::class, 'getplansdata'])->name('plans.getplansdata');

// Replace your current articles route with:
Route::get('/blog', [BlogController::class, 'publicIndex'])->name('blog');

// Replace your current single-articles route with:
Route::get('/blog/{slug}', [BlogController::class, 'publicShow'])->name('single-blog');

// Legacy Articles Redirects
Route::redirect('/articles', '/blog', 301)->name('articles');
Route::get('/single-articles/{slug}', function ($slug) {
    return redirect()->route('single-blog', ['slug' => $slug], 301);
});
Route::get('/knowledge-base', [KbController::class, 'publicIndex'])->name('knowledge-base');
Route::get('/knowledge-base/{slug}', [KbController::class, 'publicShow'])->name('single-kb');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->middleware('throttle:10,1')->name('newsletter.subscribe');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
Route::post('/content/{blog}/feedback', [ContentFeedbackController::class, 'store'])->middleware('throttle:20,1')->name('content.feedback');
Route::post('/promotions/{placement}/impression', [PromotionTrackingController::class, 'impression'])->middleware('throttle:60,1')->name('promotions.impression');
Route::get('/promotions/{placement}/go', [PromotionTrackingController::class, 'click'])->middleware('throttle:60,1')->name('promotions.click');

Route::get('/domains', [DomainController::class, 'getDomainName'])->name('domain-name');
Route::redirect('/domain-name', '/domains', 301);
Route::post('/domain-search', [DomainController::class, 'searchDomain'])
    ->middleware('throttle:domain-search')
    ->name('domain.search');
Route::post('/domain-suggestions/next', [DomainController::class, 'popNextSuggestion'])
    ->middleware('throttle:domain-suggestion-poll')
    ->name('domain.suggestions.next');
Route::post('/domain-suggestions/status', [DomainController::class, 'suggestionStatus'])
    ->middleware('throttle:domain-suggestion-poll')
    ->name('domain.suggestions.status');

Route::get('/refund-policy', function () {
    return view('user.refund-policy');
})->name('refund-policy');

Route::get('/ssl-certificates', fn (HostingPageController $controller) => $controller->show('ssl'))->name('ssl');

Route::get('/website-migration', function () {
    return view('user.website-migration');
})->name('website-migration');

Route::get('/backups-security', function () {
    return view('user.backups-security');
})->name('backups-security');
Route::get('/about-us', function () {
    return view('user.about-us');
})->name('about-us');

Route::get('/development', [BlogController::class, 'showDevelopment'])->name('development');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Sitemap Routes
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/blog/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'blogs'])->name('sitemap.blogs');
Route::get('/knowledge-base/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'kb'])->name('sitemap.kb');

// Category Routes
// Moved to auth group
require __DIR__ . '/auth.php';
Route::get('/site-media/{path}', [SiteMediaController::class, 'file'])
    ->where('path', '.*\.webp')
    ->name('site-media.file');
