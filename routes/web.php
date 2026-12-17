<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\CaseManagementController;
use App\Http\Controllers\Admin\EnquiryCrmController;
use App\Http\Controllers\Admin\LawyerManagementController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\SeminarCampaignController;
use App\Http\Controllers\Admin\SeoSecurityController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\AdvocateRegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\ClientPortalController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\LawyerPortalController;
use App\Http\Controllers\PrivateDocumentController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\SeminarController;
use Illuminate\Support\Facades\Route;

// Public Website & SEO Routes
Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/media/{path}', [PublicSiteController::class, 'media'])->where('path', '.*')->name('public.media');
Route::get('/storage/{path}', [PublicSiteController::class, 'media'])->where('path', '.*');
Route::get('/sitemap.xml', [PublicSiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicSiteController::class, 'robots'])->name('robots');
Route::get('/unsubscribe/{client}/{token}', [PublicSiteController::class, 'unsubscribe'])->name('unsubscribe');

// Lawyer Network & Advocate Registration
Route::get('/lawyer-network', [PublicSiteController::class, 'lawyerNetwork'])->name('lawyer.network');
Route::get('/register-as-an-advocate', [AdvocateRegistrationController::class, 'create'])->name('advocate.register');
Route::post('/register-as-an-advocate', [AdvocateRegistrationController::class, 'store'])->name('advocate.register.store');

// Client Online Enquiry & Consultation
Route::get('/online-legal-consultation', [EnquiryController::class, 'create'])->name('enquiry.create');
Route::get('/contact-us', [EnquiryController::class, 'create'])->name('contact');
Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiry.store');

// Seminars
Route::get('/seminars-events', [PublicSiteController::class, 'seminars'])->name('seminars.index');
Route::get('/seminars/{seminar:slug}', [SeminarController::class, 'show'])->name('seminars.show');
Route::post('/seminars/{seminar}/register', [SeminarController::class, 'register'])->name('seminars.register');
Route::post('/seminars/feedback/{registration}', [SeminarController::class, 'submitFeedback'])->name('seminars.feedback');

// Blog Single Post
Route::get('/blog-legal-updates/{slug}', [PublicSiteController::class, 'blogShow'])->name('blog.show');

// Authentication & 2FA Routes
Route::get('/client-login', [AuthController::class, 'showClientLogin'])->name('client.login');
Route::get('/lawyer-login', [AuthController::class, 'showLawyerLogin'])->name('lawyer.login');
Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Shared Case Update & Private Document Routes (authorized per role/ownership)
    Route::post('/cases/{case}/updates', [CaseController::class, 'addDailyUpdate'])->name('cases.updates.store');
    Route::post('/cases/{case}/documents', [CaseController::class, 'uploadDocument'])->name('cases.documents.store');
    Route::get('/documents/case/{document}/download', [CaseController::class, 'downloadDocument'])->name('cases.documents.download');
    Route::get('/private-documents/case/{document}', [PrivateDocumentController::class, 'downloadCaseDocument'])->name('private.case-document');
    Route::get('/private-documents/advocate/{document}', [PrivateDocumentController::class, 'downloadAdvocateDocument'])->name('private.advocate-document');
    Route::get('/private-documents/enquiry/{enquiry}', [PrivateDocumentController::class, 'downloadEnquiryDocument'])->name('private.enquiry-document');
});

// Client Portal
Route::middleware(['auth', 'role:client,super_admin'])
    ->prefix('client-portal')
    ->name('client.')
    ->group(function () {
        Route::get('/', [ClientPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/cases/{case}', [ClientPortalController::class, 'showCase'])->name('cases.show');
        Route::post('/profile', [ClientPortalController::class, 'updateProfile'])->name('profile.update');
        Route::post('/queries', [ClientPortalController::class, 'submitQuery'])->name('queries.store');
    });

// Lawyer Portal
Route::middleware(['auth', 'role:registered_lawyer,advocate,senior_advocate,super_admin'])
    ->prefix('lawyer-portal')
    ->name('lawyer.')
    ->group(function () {
        Route::get('/', [LawyerPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/cases/{case}', [LawyerPortalController::class, 'showCase'])->name('cases.show');
        Route::post('/profile', [LawyerPortalController::class, 'updateProfile'])->name('profile.update');
        Route::patch('/tasks/{task}', [LawyerPortalController::class, 'updateTaskStatus'])->name('tasks.update');
    });

// Admin & CRM Panel
Route::middleware(['auth', 'role:super_admin,administrator,founder_management,senior_advocate,advocate,immigration_consultant,crm_manager,marketing_manager,accountant'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/contact', [AdminProfileController::class, 'updateFirmContact'])->name('profile.contact.update');
        Route::post('/profile/social', [AdminProfileController::class, 'updateSocialLinks'])->name('profile.social.update');
        Route::post('/profile/disclaimer', [AdminProfileController::class, 'updateDisclaimer'])->name('profile.disclaimer.update');
        Route::post('/profile/logo', [AdminProfileController::class, 'updateLogo'])->name('profile.logo.update');
        Route::delete('/profile/logo', [AdminProfileController::class, 'resetLogo'])->name('profile.logo.reset');
        Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
        Route::get('/export/{module}', [AdminDashboardController::class, 'exportCsv'])->name('export');

        // Enquiries & Leads
        Route::get('/enquiries', [EnquiryCrmController::class, 'enquiries'])->name('enquiries.index');
        Route::post('/enquiries/{enquiry}/open', [EnquiryCrmController::class, 'openEnquiry'])->name('enquiries.open');
        Route::patch('/enquiries/{enquiry}', [EnquiryCrmController::class, 'updateEnquiry'])->name('enquiries.update');
        Route::post('/enquiries/{enquiry}/convert', [EnquiryCrmController::class, 'convertEnquiry'])->name('enquiries.convert');
        Route::get('/leads', [EnquiryCrmController::class, 'leads'])->name('leads.index');
        Route::patch('/leads/{lead}', [EnquiryCrmController::class, 'updateLead'])->name('leads.update');

        // Clients, Appointments & Tasks
        Route::get('/clients', [OperationsController::class, 'clients'])->name('clients.index');
        Route::post('/clients', [OperationsController::class, 'storeClient'])->name('clients.store');
        Route::post('/clients/{client}/anonymize', [OperationsController::class, 'deleteClientData'])->name('clients.anonymize');
        Route::get('/appointments', [OperationsController::class, 'appointments'])->name('appointments.index');
        Route::post('/appointments', [OperationsController::class, 'storeAppointment'])->name('appointments.store');
        Route::get('/tasks', [OperationsController::class, 'tasks'])->name('tasks.index');
        Route::post('/tasks', [OperationsController::class, 'storeTask'])->name('tasks.store');
        Route::patch('/tasks/{task}', [OperationsController::class, 'updateTaskStatus'])->name('tasks.update');

        // Case Management
        Route::get('/cases', [CaseManagementController::class, 'index'])->name('cases.index');
        Route::post('/cases', [CaseManagementController::class, 'store'])->name('cases.store');
        Route::get('/cases/{case}', [CaseManagementController::class, 'show'])->name('cases.show');
        Route::patch('/cases/{case}', [CaseManagementController::class, 'update'])->name('cases.update');

        // Lawyer Management
        Route::get('/lawyers', [LawyerManagementController::class, 'index'])->name('lawyers.index');
        Route::get('/lawyers/{advocate}', [LawyerManagementController::class, 'show'])->name('lawyers.show');
        Route::patch('/lawyers/{advocate}', [LawyerManagementController::class, 'update'])->name('lawyers.update');
        Route::post('/lawyers/{advocate}/verify', [LawyerManagementController::class, 'verify'])->name('lawyers.verify');
        Route::get('/lawyers/documents/{document}/download', [LawyerManagementController::class, 'downloadDocument'])->name('lawyers.documents.download');

        // Seminars & Templates
        Route::get('/seminars', [SeminarCampaignController::class, 'seminars'])->name('seminars.index');
        Route::post('/seminars', [SeminarCampaignController::class, 'storeSeminar'])->name('seminars.store');
        Route::get('/seminars/{seminar}/participants', [SeminarCampaignController::class, 'exportSeminarParticipants'])->name('seminars.participants');
        Route::post('/seminars/{seminar}/reminders', [SeminarCampaignController::class, 'sendSeminarReminders'])->name('seminars.reminders');
        Route::patch('/templates/{template}', [SeminarCampaignController::class, 'updateTemplate'])->name('templates.update');

        // WordPress-Style SEO & Content CMS
        Route::get('/seo-cms', [SeoSecurityController::class, 'seoCms'])->name('seo-cms.index');
        Route::get('/seo-cms/pages/{page}/edit', [SeoSecurityController::class, 'editPage'])->name('seo-cms.pages.edit');
        Route::patch('/seo-cms/pages/{page}', [SeoSecurityController::class, 'updatePageSeo'])->name('seo-cms.pages.update');
        Route::get('/seo-cms/posts/create', [SeoSecurityController::class, 'createBlog'])->name('seo-cms.blogs.create');
        Route::post('/seo-cms/blogs', [SeoSecurityController::class, 'storeBlog'])->name('seo-cms.blogs.store');
        Route::get('/seo-cms/posts/{blog}/edit', [SeoSecurityController::class, 'editBlog'])->name('seo-cms.blogs.edit');
        Route::patch('/seo-cms/blogs/{blog}', [SeoSecurityController::class, 'updateBlog'])->name('seo-cms.blogs.update');
        Route::delete('/seo-cms/blogs/{blog}', [SeoSecurityController::class, 'destroyBlog'])->name('seo-cms.blogs.destroy');
        Route::get('/sliders', [SliderController::class, 'index'])->name('sliders.index');
        Route::post('/sliders', [SliderController::class, 'store'])->name('sliders.store');
        Route::patch('/sliders/{slider}', [SliderController::class, 'update'])->name('sliders.update');
        Route::delete('/sliders/{slider}', [SliderController::class, 'destroy'])->name('sliders.destroy');

        // Success Stories & Testimonials (WordPress Post Style)
        Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
        Route::get('/testimonials/create', [TestimonialController::class, 'create'])->name('testimonials.create');
        Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
        Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
        Route::patch('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
        Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

        // Appearance -> Menus (Drag & Drop)
        Route::get('/appearance/menus', [MenuController::class, 'index'])->name('menus.index');
        Route::post('/appearance/menus/custom', [MenuController::class, 'storeCustom'])->name('menus.custom');
        Route::post('/appearance/menus/pages', [MenuController::class, 'storePages'])->name('menus.pages');
        Route::post('/appearance/menus/reorder', [MenuController::class, 'reorder'])->name('menus.reorder');
        Route::post('/appearance/menus/footer-title', [MenuController::class, 'updateFooterTitle'])->name('menus.footer-title');
        Route::patch('/appearance/menus/{menuItem}', [MenuController::class, 'update'])->name('menus.update');
        Route::delete('/appearance/menus/{menuItem}', [MenuController::class, 'destroy'])->name('menus.destroy');
        Route::get('/users-roles', [SeoSecurityController::class, 'usersAndRoles'])->name('users-roles.index');
        Route::post('/users', [SeoSecurityController::class, 'storeUser'])->name('users.store');
        Route::patch('/roles/{role}/permissions', [SeoSecurityController::class, 'syncRolePermissions'])->name('roles.permissions');
        Route::get('/security-logs', [SeoSecurityController::class, 'logsAndSecurity'])->name('security-logs.index');
        Route::get('/backup', [SeoSecurityController::class, 'exportBackup'])->name('backup.export');
    });

// All remaining SEO website pages (37-page specification)
Route::get('/{slug}', [PublicSiteController::class, 'page'])
    ->where('slug', 'about|founder-leadership|legal-team|our-expertise|legal-services|family-law|criminal-law|civil-law|property-revenue-matters|fraud-financial-disputes|nri-legal-services|legal-documentation|notary-attestation-assistance|affidavit-certificate-assistance|passport-police-clearance-assistance|immigration-services|portugal-european-immigration|uk-immigration-assistance|usa-immigration-assistance|canada-immigration-assistance|australia-immigration-assistance|success-stories|blog-legal-updates|news-announcements|faq|privacy-policy|terms-conditions|disclaimer')
    ->name('website.page');
