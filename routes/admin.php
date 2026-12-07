<?php


use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Comment\CommentController;
use App\Http\Controllers\Council\CouncilController;
use App\Http\Controllers\Law\LawController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Note\NoteController;
use App\Http\Controllers\Permission\PermissionController;
use App\Http\Controllers\Post\PostController;
use App\Http\Controllers\Question\QuestionController;
use App\Http\Controllers\Setting\SettingController;
use App\Http\Controllers\User\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::controller(AdminController::class)->group(function () {
    Route::post('/login', 'Login');
});

Route::group(['middleware' => ['auth:Admin', 'scope:Admin']], function () {


    Route::controller(CategoryController::class)->group(function () {
        Route::post('/create_category', 'store');
        Route::post('/update_one_category/{id}', 'update');
        Route::post('/close_open_category/{id}', 'closeOpenCategory');
        Route::delete('/delete_one_category/{id}', 'destroy');
        Route::get('/get_categories', 'index')->name('get_categories');
        Route::get('/get_one_category/{id}', 'get_one')->name('get_one_category');

    });


    Route::controller(PostController::class)->group(function () {
        Route::post('/create_post', 'store');
        Route::post('/update_one_post/{id}', 'update');
        Route::post('/close_open_post/{id}', 'closeOpenPost');
        Route::delete('/delete_one_post/{id}', 'destroy');
        Route::get('/get_posts', 'indexPagination')->name('get_posts');
        Route::get('/get_one_post/{id}', 'get_one')->name('get_one_post');
        Route::get('/get_post_comments/{id}', 'getPostComments');
        Route::get('/get_locations', 'GetLocations');

    });

    Route::controller(SettingController::class)->group(function () {
        Route::post('/create_setting', 'store');
        Route::post('/update_logo', 'UpdateLogo');
        Route::post('/update_about_us', 'UpdateAboutUs');
        Route::post('/update_short_about_us', 'UpdateAboutUs');
        Route::get('/get_settings', 'getSettings');
        Route::delete('/delete_setting/{id}', 'destroy');


    });

    Route::controller(CommentController::class)->group(function () {
        Route::delete('/delete_post_comment/{id}', 'destroy');
    });


    Route::controller(MemberController::class)->group(function () {
        Route::post('/create_member', 'store');
        Route::post('/update_one_member/{id}', 'update');
        Route::delete('/delete_one_member/{id}', 'destroy');
        Route::get('/get_members', 'indexPagination')->name('get_members');
        Route::get('/get_one_member/{id}', 'get_one')->name('get_one_member');
        Route::post('/close_open_member/{id}', 'closeOpenMember');
        Route::get('/get_positions', 'GetPositions');
    });

    Route::controller(CouncilController::class)->group(function () {
        Route::post('/create_council', 'store');
        Route::post('/update_one_council/{id}', 'update');
        Route::post('/close_open_council/{id}', 'closeOpenCouncil');
        Route::post('/assign_council_members/{id}', 'assignMembers');
        Route::post('/detach_council_member/{id}', 'detachMember');
        Route::delete('/delete_one_council/{id}', 'destroy');
        Route::get('/get_councils', 'indexPagination')->name('get_councils');
        Route::get('/get_one_council/{id}', 'get_one')->name('get_one_council');
    });

    Route::controller(LawController::class)->group(function () {
        Route::post('/create_law', 'store');
        Route::post('/close_open_law/{id}', 'closeOpenLaw');
        Route::post('/update_one_law/{id}', 'update');
        Route::delete('/delete_one_law/{id}', 'destroy');
        Route::get('/get_laws', 'indexPagination')->name('get_laws');
        Route::get('/get_one_law/{id}', 'get_one')->name('get_one_law');
    });

    Route::controller(QuestionController::class)->group(function () {
        Route::post('/create_question', 'store');
        Route::post('/close_open_question/{id}', 'closeOpenQuestion');
        Route::delete('/delete_one_question/{id}', 'destroy');
        Route::get('/get_questions', 'indexPagination')->name('get_questions');

    });


    Route::controller(AdminController::class)->group(function () {

        Route::post('/logout', 'Logout');
        Route::post('/create_sub_admin', 'store');
        Route::post('/close_open_sub_admin/{id}', 'closeOpenAdmin');
        Route::delete('/delete_one_sub_admin/{id}', 'destroy');
        Route::post('/update_one_sub_admin/{id}', 'update');
        Route::get('/get_sub_admin_permissions/{id}', 'GetSubAdminPermissions');
        Route::post('/update_sub_admin_permissions/{id}', 'UpdateSubAdminPermissions');
        Route::get('/get_sub_admins', 'index');
        Route::get('/get_one_sub_admin/{id}', 'get_one');

    });

    Route::controller(NoteController::class)->group(function () {

        Route::get('/get_all_notes', 'indexPagination');

    });


    Route::controller(PermissionController::class)->group(function () {

        Route::get('/get_all_permissions', 'index');

    });


    Route::controller(UserController::class)->group(function () {

        Route::get('/get_users', 'indexPagination');
        Route::delete('/delete_one_user/{id}', 'destroy');
        Route::post('/close_open_user/{id}', 'closeOpenUser');

    });


});

