<?php


use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Comment\CommentController;
use App\Http\Controllers\Council\CouncilController;
use App\Http\Controllers\Law\LawController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Note\NoteController;
use App\Http\Controllers\Post\PostController;
use App\Http\Controllers\Question\QuestionController;
use App\Http\Controllers\Search\SearchController;
use App\Http\Controllers\Setting\SettingController;
use App\Http\Controllers\UserAnswer\UserAnswerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::controller(CategoryController::class)->group(function () {
    Route::get('/get_categories', 'index')->name('get_categories');
});

Route::controller(PostController::class)->group(function () {
    Route::get('/get_posts', 'indexPagination')->name('get_posts');
    Route::get('/get_one_post/{id}', 'get_one')->name('get_one_post_user');
    Route::get('/get_post_comments/{id}', 'getPostComments');
});


Route::controller(MemberController::class)->group(function () {
    Route::get('/get_members', 'indexPagination')->name('get_members');
    Route::get('/get_one_member/{id}', 'get_one')->name('get_one_member_user');
});

Route::controller(CouncilController::class)->group(function () {
    Route::get('/get_councils', 'indexPagination')->name('get_councils');
    Route::get('/get_one_council/{id}', 'get_one')->name('get_one_council_user');
});

Route::controller(LawController::class)->group(function () {
    Route::get('/get_laws', 'indexPagination')->name('get_laws');
    Route::get('/get_one_law/{id}', 'get_one')->name('get_one_law_user');
});

Route::controller(QuestionController::class)->group(function () {
    Route::post('/create_question', 'store');
    Route::post('/close_open_question/{id}', 'closeOpenQuestion');
    Route::delete('/delete_one_question/{id}', 'destroy');

});


Route::group(['middleware' => ['auth:User', 'scope:User']], function () {
    Route::post('/logout', [AuthController::class, 'Logout']);
    Route::post('/create_comment', [CommentController::class, 'store']);
    Route::post('/create_note', [NoteController::class, 'store']);
    Route::post('/create_user_answer', [UserAnswerController::class, 'store']);
    Route::get('/get_questions', [QuestionController::class, 'indexPagination'])->name('get_questions_user');


});


Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback']);


Route::get('/get_settings', [SettingController::class, 'GetSettings'])->name('get_settings_user');

Route::get('/search', [SearchController::class, 'Search'])->name('search');


//Route::controller(BranchController::class)->group(function () {
//    Route::post('/create_branch', 'store');
//    Route::post('/update_one_branch/{id}', 'update');
//    Route::get('/get_branches', 'index');
//    Route::get('/get_one_branch/{id}', 'get_one');
//    Route::delete('/delete_one_branch/{id}', 'destroy');
//});
//
//Route::controller(CategoryController::class)->group(function () {
//    Route::post('/create_category', 'store');
//    Route::post('/update_one_category/{id}', 'update');
//    Route::get('/get_categories', 'index');
//    Route::get('/get_one_category/{id}', 'get_one');
//    Route::delete('/delete_one_category/{id}', 'destroy');
//});
//
//Route::controller(ItemController::class)->group(function () {
//    Route::post('/create_item', 'store');
//    Route::get('/get_items', 'index');
//    Route::get('/get_one_item/{id}', 'get_one');
//    Route::delete('/delete_one_item/{id}', 'destroy');
//    Route::post('/update_one_item/{id}', 'update');
//    Route::post('/add_item_images/{id}','AddItemImages');
//    Route::post('/delete_item_images/{id}','DeleteItemImages');
//});
//
//Route::controller(RateController::class)->group(function () {
//    Route::post('/create_rate', 'store');
//    Route::get('/get_rates', 'index');
//
//});

