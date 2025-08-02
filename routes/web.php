<?php

use App\Http\Controllers\ACL\ACLController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Content\AboutController;
use App\Http\Controllers\Content\FilesController;
use App\Http\Controllers\Content\RoadmapController;
use App\Http\Controllers\Contest\ContestController;
use App\Http\Controllers\FAQ\FaqItemController;
use App\Http\Controllers\FAQ\FaqSectionController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\ForceCoin\AboutController as ForceCoinAboutController;
use App\Http\Controllers\ForceCoin\FAQController;
use App\Http\Controllers\ForceCoin\RoadmapController as ForceCoinRoadmapController;
use App\Http\Controllers\ForceCoin\SmartContractController as ForcecoinSmartContractController;
use App\Http\Controllers\KYC\AMLController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SmartContractController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\TextTestimonialController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserFeedbackController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\VariableController;
use App\Http\Controllers\VideoTestimonialController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/**
 * Уведомление для пользователей роль которых не содержит прав
 */
Route::get('/no-permissions', function () {
    return view('errors.no-permissions');
})->name('no.permissions');

Route::get(
    '/',
    function () {
        return redirect('/login');
    }
);

Route::middleware('auth')->group(
    function () {

        Route::prefix('settings')->name('settings.')->group(
            function () {
                Route::get('/', [SettingsController::class, 'edit'])->name('edit');
                Route::put('/update', [SettingsController::class, 'update'])->name('update');
            }
        );

        Route::resource('category', CategoryController::class);

        Route::prefix('posts')->group(
            function () {
                Route::get('archive', [PostController::class, 'getArchive'])->name('posts.archive');
                Route::get('favorite', [PostController::class, 'getFavorite'])->name('posts.favorite');
                Route::get('news', [PostController::class, 'getNews'])->name('posts.news');
                Route::get('events', [PostController::class, 'getEvents'])->name('posts.events');
            }
        );

        Route::resource('post', PostController::class);
        Route::get('post/{post}/comments', [PostController::class, 'comments'])->name('posts.comments');
        Route::get('post/comment/{comment}/answers', [PostController::class, 'getAnswers'])->name('posts.comment.answers');
        Route::post('post/{post}/comments/delete', [PostController::class, 'commentsAnswersDelete'])->name('posts.comments.delete');
        Route::get('/testimonial-video/priority', [VideoTestimonialController::class, 'getPriority'])->name('testimonial-video.priority');
        Route::put('/testimonial-video/{id}/priority', [VideoTestimonialController::class, 'putPriority'])->name('testimonial-video.update-priority');
        Route::resource('testimonial-video', VideoTestimonialController::class);
        Route::resource('variable', VariableController::class);

        Route::prefix('testimonials-text')->name('testimonials-text.')->group(
            function () {
                Route::get('/', [TextTestimonialController::class, 'index'])->name('index');
                Route::post('/', [TextTestimonialController::class, 'store'])->name('store');
                Route::get('/create', [TextTestimonialController::class, 'create'])->name('create');
                Route::get('/{id}', [TextTestimonialController::class, 'show'])->name('show');
                Route::get('/{id}/edit', [TextTestimonialController::class, 'edit'])->name('edit');
                Route::post('/{id}', [TextTestimonialController::class, 'update'])->name('update');
                Route::delete('/{id}', [TextTestimonialController::class, 'destroy'])->name('destroy');
                Route::post('/accepted/{id}', [TextTestimonialController::class, 'accepted'])->name('accepted');
                Route::post('/declined/{id}', [TextTestimonialController::class, 'declined'])->name('declined');
                Route::post('/favorite/{id}', [TextTestimonialController::class, 'favorite'])->name('favorite');
            }
        );

        Route::resource('notification', NotificationController::class);
        Route::resource('contest', ContestController::class)->except('show');
        Route::resource('user-feedback', UserFeedbackController::class)->except('show', 'create');

        Route::get('acl/{userRole}/edit', [ACLController::class, 'edit'])->name('acl.edit');
        Route::post('acl/{userRole}/update', [ACLController::class, 'update'])->name('acl.update');

        Route::get('avatar', [AvatarController::class, 'index'])->name('avatar.index');
        Route::post('reset/{user}/avatar', [AvatarController::class, 'update'])->name('avatar.update');

        Route::get('aml-form', [AMLController::class, 'form']);
        Route::get('aml-applicant', [AMLController::class, 'applicant']);
        Route::prefix('aml')->name('aml.')->group(
            function () {
                Route::get('verification', [AMLController::class, 'getVerification'])->name('getVerification');
            }
        );
        Route::get('user/{user}/statistic', [StatisticController::class, 'index'])->name('user.statistic');
        Route::get('user/{user}/statistic/ajax', [StatisticController::class, 'ajax'])->name('user.statistic.ajax');

        Route::prefix('content')->name('content.')->group(function () {

            Route::prefix('roadmap')->name('roadmap.')->group(function () {
                Route::get('/', [RoadmapController::class, 'index'])->name('index');
                Route::get('/{id}', [RoadmapController::class, 'show'])->name('show');
                Route::post('/store', [RoadmapController::class, 'store'])->name('store');
                Route::post('/update/{id}', [RoadmapController::class, 'update'])->name('update');
                Route::delete('/{roadmap}', [RoadmapController::class, 'destroy'])->name('destroy');
            });

            Route::prefix('about')->name('about.')->group(
                function () {
                    Route::get('/', [AboutController::class, 'index'])->name('index');
                    Route::get('/show/{about}', [AboutController::class, 'show'])->name('show');
                    // Route::post('/store', [AboutController::class, 'store'])->name('store');
                    // Route::post('/update/{id}', [AboutController::class, 'update'])->name('update');
                    // Route::delete('/{about}', [AboutController::class, 'destroy'])->name('destroy');
                    Route::get('/show/language/{id}', [AboutController::class, 'showLanguage'])->name('show.language');
                    Route::post('/store/language', [AboutController::class, 'storeLanguage'])->name('store.language');
                    Route::post('/update/language/{id}', [AboutController::class, 'updateLanguage'])->name('update.language');
                    Route::delete('language/{id}', [AboutController::class, 'destroyLanguage'])->name('destroy.language');
                }
            );

            Route::prefix('footer')->name('footer.')->group(
                function () {
                    Route::get('/', [FooterController::class, 'index'])->name('index');
                    Route::post('/store', [FooterController::class, 'store'])->name('store');
                    Route::post('/update/{id}', [FooterController::class, 'update'])->name('update');
                    Route::delete('/{footer}', [FooterController::class, 'destroy'])->name('destroy');
                    Route::get('/show-languages/{id}', [FooterController::class, 'showLanguages'])->name('showLanguages');
                    Route::get('/show-language/{id}', [FooterController::class, 'showLanguage'])->name('showLanguage');
                    Route::post('/store-languages', [FooterController::class, 'storeLanguage'])->name('storeLanguage');
                    Route::delete('language/{id}', [FooterController::class, 'destroyLanguage'])->name('destroy.language');
                }
            );

            Route::prefix('files')->name('files.')->group(function () {
                Route::get('/', [FilesController::class, 'index'])->name('index');
                Route::get('/ajax', [FilesController::class, 'ajax'])->name('ajax');
                Route::post('/delete/{file}', [FilesController::class, 'delete'])->name('delete');
                Route::post('/lock/{file}', [FilesController::class, 'lock'])->name('lock');

                Route::post('/upload', [FilesController::class, 'upload'])->name('upload');
            });

            Route::resource('smart-contracts', SmartContractController::class);

            Route::prefix('terms')->name('terms.')->group(
                function () {
                    Route::get('/', [TermsController::class, 'index'])->name('index');
                    Route::get('/show/{term}', [TermsController::class, 'show'])->name('show');
                    Route::post('/store/', [TermsController::class, 'store'])->name('store');
                    Route::post('/update/{id}', [TermsController::class, 'update'])->name('update');
                    Route::delete('/{about}', [TermsController::class, 'destroy'])->name('destroy');
                    Route::get('/show/language/{id}', [TermsController::class, 'showLanguage'])->name('show.language');
                    Route::post('/store/language', [TermsController::class, 'storeLanguage'])->name('store.language');
                    Route::post('/update/language/{id}', [TermsController::class, 'updateLanguage'])->name('update.language');
                    Route::delete('language/{id}', [TermsController::class, 'destroyLanguage'])->name('destroy.language');
                }
            );
        });

        Route::prefix('forcecoin')->name('forcecoin.')->group(
            function () {
                Route::resource('smart-contracts', ForcecoinSmartContractController::class);
                Route::prefix('faq')->name('faq.')->group(function () {
                    Route::get('/', [FAQController::class, 'index'])->name('index');
                    Route::get('/show/{faq}', [FAQController::class, 'show'])->name('show');
                    Route::post('/store/', [FAQController::class, 'store'])->name('store');
                    Route::post('/update/{id}', [FAQController::class, 'update'])->name('update');
                    Route::delete('/{about}', [FAQController::class, 'destroy'])->name('destroy');
                    Route::get('/show/language/{id}', [FAQController::class, 'showLanguage'])->name('show.language');
                    Route::post('/store/language', [FAQController::class, 'storeLanguage'])->name('store.language');
                    Route::post('/update/language/{id}', [FAQController::class, 'updateLanguage'])->name('update.language');
                    Route::delete('language/{id}', [FAQController::class, 'destroyLanguage'])->name('destroy.language');
                });
                Route::prefix('roadmap')->name('roadmap.')->group(function () {
                    Route::get('/', [ForceCoinRoadmapController::class, 'index'])->name('index');
                    Route::get('/show/{roadmap}', [ForceCoinRoadmapController::class, 'show'])->name('show');
                    Route::delete('/{roadmap}', [ForceCoinRoadmapController::class, 'destroy'])->name('destroy');
                    Route::get('/show/language/{id}', [ForceCoinRoadmapController::class, 'showLanguage'])->name('show.language');
                    Route::post('/store/language', [ForceCoinRoadmapController::class, 'storeLanguage'])->name('store.language');
                    Route::post('/update/language/{id}', [ForceCoinRoadmapController::class, 'updateLanguage'])->name('update.language');
                    Route::delete('language/{id}', [ForceCoinRoadmapController::class, 'destroyLanguage'])->name('destroy.language');
                    Route::post('/update/{roadmap}', [ForceCoinRoadmapController::class, 'update'])->name('updateStaticData');
                });
                Route::prefix('about')->name('about.')->group(function () {
                    Route::get('/', [ForceCoinAboutController::class, 'index'])->name('index');
                    Route::get('/show/{about}', [ForceCoinAboutController::class, 'show'])->name('show');
                    Route::post('/store/', [ForceCoinAboutController::class, 'store'])->name('store');
                    Route::delete('/{about}', [ForceCoinAboutController::class, 'destroy'])->name('destroy');
                    Route::get('/show/language/{id}', [ForceCoinAboutController::class, 'showLanguage'])->name('show.language');
                    Route::post('/store/language', [ForceCoinAboutController::class, 'storeLanguage'])->name('store.language');
                    Route::post('/update/language/{id}', [ForceCoinAboutController::class, 'updateLanguage'])->name('update.language');
                    Route::delete('language/{id}', [ForceCoinAboutController::class, 'destroyLanguage'])->name('destroy.language');
                });
            }
        );
        Route::prefix('faq')->name('faq.')->group(function () {
            Route::resource('sections', FaqSectionController::class)->except('show');

            // Основные маршруты для элементов FAQ
            Route::resource('sections.items', FaqItemController::class)
                ->except(['edit', 'update', 'destroy']);

            // Маршруты для работы с переводами и удалением
            Route::prefix('items')->name('items.')->group(function () {
                Route::delete('{item}', [FaqItemController::class, 'destroy'])->name('destroy');
                Route::get('{item}/translations', [FaqItemController::class, 'translations'])->name('translations');
                Route::put('{item}/translations', [FaqItemController::class, 'updateTranslations'])->name('translations.update');
                Route::post('update-order', [FaqItemController::class, 'updateOrder'])->name('updateOrder');
            });

            Route::prefix('sections')->name('sections.')->group(function () {
                Route::get('{section}/translations', [FaqSectionController::class, 'translations'])->name('translations');
                Route::put('{section}/translations', [FaqSectionController::class, 'updateTranslations'])->name('translations.update');
            });
        });

        Route::prefix('admin-management')->middleware('super-admin')->group(function () {
            Route::get('/', [AdminManagementController::class, 'index'])->name('admin.management.index');
            Route::get('/create', [AdminManagementController::class, 'create'])->name('admin.management.create');
            Route::post('/', [AdminManagementController::class, 'store'])->name('admin.management.store');
            Route::get('/{admin}/edit', [AdminManagementController::class, 'edit'])->name('admin.management.edit');
            Route::put('/{admin}', [AdminManagementController::class, 'update'])->name('admin.management.update');
            Route::delete('/{admin}', [AdminManagementController::class, 'destroy'])->name('admin.management.destroy');
        });

        Route::prefix('admin')->group(
            function () {
                Route::get('role', [UserRoleController::class, 'index'])->name('user.role.index');
                Route::get('role/{userRole}/edit', [UserRoleController::class, 'edit'])
                    ->name('user.role.edit')
                    ->middleware('prevent-superadmin-edit');
                Route::post('role/{userRole}/update', [UserRoleController::class, 'update'])->name('user.role.update');
                Route::get('role/create', [UserRoleController::class, 'create'])->name('user.role.create');
                Route::post('role/store', [UserRoleController::class, 'store'])->name('user.role.store');
                Route::delete('role/{userRole}/delete', [UserRoleController::class, 'destroy'])->name('user.role.delete');

                Route::post('verify/{user}', [UserController::class, 'verify'])->name(
                    'user.doVerify'
                );

                Route::get('{user}/statistic', [StatisticController::class, 'index'])->name('user.statistic');
                Route::get('{user}/statistic/ajax', [StatisticController::class, 'ajax'])->name('user.statistic.ajax');
            }
        );
    }
);

Route::post('aml-callback', [AMLController::class, 'callback']);

require __DIR__ . '/auth.php';
