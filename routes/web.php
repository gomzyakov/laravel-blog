<?php

use App\Http\RouteNames;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\Category\CreateController as AdminCategoryCreateController;
use App\Http\Controllers\Admin\Category\DeleteController as AdminCategoryDeleteController;
use App\Http\Controllers\Admin\Category\EditController as AdminCategoryEditController;
use App\Http\Controllers\Admin\Category\IndexController as AdminCategoryIndexController;
use App\Http\Controllers\Admin\Category\ShowController as AdminCategoryShowController;
use App\Http\Controllers\Admin\Category\StoreController as AdminCategoryStoreController;
use App\Http\Controllers\Admin\Category\UpdateController as AdminCategoryUpdateController;
use App\Http\Controllers\Admin\Main\IndexController as AdminMainIndexController;
use App\Http\Controllers\Admin\Post\CreateController as AdminPostCreateController;
use App\Http\Controllers\Admin\Post\DeleteController as AdminPostDeleteController;
use App\Http\Controllers\Admin\Post\EditController as AdminPostEditController;
use App\Http\Controllers\Admin\Post\IndexController as AdminPostIndexController;
use App\Http\Controllers\Admin\Post\ShowController as AdminPostShowController;
use App\Http\Controllers\Admin\Post\StoreController as AdminPostStoreController;
use App\Http\Controllers\Admin\Post\UpdateController as AdminPostUpdateController;
use App\Http\Controllers\Admin\Tag\CreateController as AdminTagCreateController;
use App\Http\Controllers\Admin\Tag\DeleteController as AdminTagDeleteController;
use App\Http\Controllers\Admin\Tag\EditController as AdminTagEditController;
use App\Http\Controllers\Admin\Tag\IndexController as AdminTagIndexController;
use App\Http\Controllers\Admin\Tag\ShowController as AdminTagShowController;
use App\Http\Controllers\Admin\Tag\StoreController as AdminTagStoreController;
use App\Http\Controllers\Admin\Tag\UpdateController as AdminTagUpdateController;
use App\Http\Controllers\Admin\User\CreateController as AdminUserCreateController;
use App\Http\Controllers\Admin\User\DeleteController as AdminUserDeleteController;
use App\Http\Controllers\Admin\User\EditController as AdminUserEditController;
use App\Http\Controllers\Admin\User\IndexController as AdminUserIndexController;
use App\Http\Controllers\Admin\User\ShowController as AdminUserShowController;
use App\Http\Controllers\Admin\User\StoreController as AdminUserStoreController;
use App\Http\Controllers\Admin\User\UpdateController as AdminUserUpdateController;
use App\Http\Controllers\Category\IndexController as CategoryIndexController;
use App\Http\Controllers\Category\Post\IndexController as CategoryPostIndexController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\Personal\Comment\DeleteController as PersonalCommentDeleteController;
use App\Http\Controllers\Personal\Comment\EditController as PersonalCommentEditController;
use App\Http\Controllers\Personal\Comment\IndexController as PersonalCommentIndexController;
use App\Http\Controllers\Personal\Comment\UpdateController as PersonalCommentUpdateController;
use App\Http\Controllers\Personal\Liked\DeleteController as PersonalLikedDeleteController;
use App\Http\Controllers\Personal\Liked\IndexController as PersonalLikedIndexController;
use App\Http\Controllers\Personal\Main\IndexController as PersonalMainIndexController;
use App\Http\Controllers\PlaceholderController;
use App\Http\Controllers\Post\Comment\StoreController as PostCommentStoreController;
use App\Http\Controllers\Post\Like\StoreController as PostLikeStoreController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Auth;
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

Route::get('/', [PostController::class, 'showHomepage'])->name(RouteNames::MAİN_İNDEX);

// Placeholder image generation
Route::get('/placeholder/{width}/{height}', [PlaceholderController::class, 'generate'])
    ->where(['width' => '[0-9]+', 'height' => '[0-9]+'])
    ->name(RouteNames::PLACEHOLDER_GENERATE);

Auth::routes(['verify' => false]);

Route::prefix('contacts')->group(function () {
    Route::get('/', [ContactsController::class, 'showContacts'])
        ->name(RouteNames::CONTACT_İNDEX);
});

Route::prefix('about')->group(function () {
    Route::get('/', [AboutController::class, 'showAbout'])
        ->name(RouteNames::ABOUT_İNDEX);
});

Route::prefix('category')->group(function () {
    Route::get('/', CategoryIndexController::class)->name(RouteNames::CATEGORY_İNDEX);
    Route::prefix('{category}/posts')->group(function () {
        Route::get('/', CategoryPostIndexController::class)->name(RouteNames::CATEGORY_POST_İNDEX);
    });
});

Route::prefix('post')->group(function () {
    Route::get('/{post}', [PostController::class, 'show'])->name(RouteNames::POST_SHOW);

    Route::prefix('{post}/comments')->group(function () {
        Route::post('/', PostCommentStoreController::class)->name(RouteNames::POST_COMMENTS_STORE);
    });
    Route::prefix('{post}/likes')->group(function () {
        Route::post('/', PostLikeStoreController::class)->name(RouteNames::POST_LİKES_STORE);
    });
});

Route::prefix('personal')->middleware(['auth'])->group(function () {
    Route::get('/', PersonalMainIndexController::class)->name(RouteNames::PERSONAL_MAİN_İNDEX);


    Route::prefix('liked')->group(function () {
        Route::get('/', PersonalLikedIndexController::class)->name(RouteNames::PERSONAL_LİKED_İNDEX);
        Route::delete('/{post}', PersonalLikedDeleteController::class)->name(RouteNames::PERSONAL_LİKED_DELETE);
    });
    Route::prefix('comment')->group(function () {
        Route::get('/', PersonalCommentIndexController::class)->name(RouteNames::PERSONAL_COMMENT_İNDEX);
        Route::delete('/{comment}', PersonalCommentDeleteController::class)->name(RouteNames::PERSONAL_COMMENT_DELETE);
        Route::patch('/{comment}', PersonalCommentUpdateController::class)->name(RouteNames::PERSONAL_COMMENT_UPDATE);
        Route::get('/{comment}', PersonalCommentEditController::class)->name(RouteNames::PERSONAL_COMMENT_EDİT);
    });
});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::prefix('main')->group(function () {
        Route::get('/', AdminMainIndexController::class)->name(RouteNames::ADMİN_MAİN_İNDEX);
    });
    Route::prefix('category')->group(function () {
        Route::get('/', AdminCategoryIndexController::class)->name(RouteNames::ADMİN_CATEGORY_İNDEX);
        Route::get('/create', AdminCategoryCreateController::class)->name(RouteNames::ADMİN_CATEGORY_CREATE);
        Route::post('/', AdminCategoryStoreController::class)->name(RouteNames::ADMİN_CATEGORY_STORE);
        Route::get('/{category}', AdminCategoryShowController::class)->name(RouteNames::ADMİN_CATEGORY_SHOW);
        Route::get('/{category}/edit', AdminCategoryEditController::class)->name(RouteNames::ADMİN_CATEGORY_EDİT);
        Route::patch('/{category}', AdminCategoryUpdateController::class)->name(RouteNames::ADMİN_CATEGORY_UPDATE);
        Route::delete('/{category}', AdminCategoryDeleteController::class)->name(RouteNames::ADMİN_CATEGORY_DELETE);
    });
    Route::prefix('tag')->group(function () {
        Route::get('/', AdminTagIndexController::class)->name(RouteNames::ADMİN_TAG_İNDEX);
        Route::get('/create', AdminTagCreateController::class)->name(RouteNames::ADMİN_TAG_CREATE);
        Route::post('/', AdminTagStoreController::class)->name(RouteNames::ADMİN_TAG_STORE);
        Route::get('/{tag}', AdminTagShowController::class)->name(RouteNames::ADMİN_TAG_SHOW);
        Route::get('/{tag}/edit', AdminTagEditController::class)->name(RouteNames::ADMİN_TAG_EDİT);
        Route::patch('/{tag}', AdminTagUpdateController::class)->name(RouteNames::ADMİN_TAG_UPDATE);
        Route::delete('/{tag}', AdminTagDeleteController::class)->name(RouteNames::ADMİN_TAG_DELETE);
    });
    Route::prefix('post')->group(function () {
        Route::get('/', AdminPostIndexController::class)->name(RouteNames::ADMİN_POST_İNDEX);
        Route::get('/create', AdminPostCreateController::class)->name(RouteNames::ADMİN_POST_CREATE);
        Route::post('/', AdminPostStoreController::class)->name(RouteNames::ADMİN_POST_STORE);
        Route::get('/{post}', AdminPostShowController::class)->name(RouteNames::ADMİN_POST_SHOW);
        Route::get('/{post}/edit', AdminPostEditController::class)->name(RouteNames::ADMİN_POST_EDİT);
        Route::patch('/{post}', AdminPostUpdateController::class)->name(RouteNames::ADMİN_POST_UPDATE);
        Route::delete('/{post}', AdminPostDeleteController::class)->name(RouteNames::ADMİN_POST_DELETE);
    });
    Route::prefix('user')->group(function () {
        Route::get('/', AdminUserIndexController::class)->name(RouteNames::ADMİN_USER_İNDEX);
        Route::get('/create', AdminUserCreateController::class)->name(RouteNames::ADMİN_USER_CREATE);
        Route::post('/', AdminUserStoreController::class)->name(RouteNames::ADMİN_USER_STORE);
        Route::get('/{user}', AdminUserShowController::class)->name(RouteNames::ADMİN_USER_SHOW);
        Route::get('/{user}/edit', AdminUserEditController::class)->name(RouteNames::ADMİN_USER_EDİT);
        Route::patch('/{user}', AdminUserUpdateController::class)->name(RouteNames::ADMİN_USER_UPDATE);
        Route::delete('/{user}', AdminUserDeleteController::class)->name(RouteNames::ADMİN_USER_DELETE);
    });
});
