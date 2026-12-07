<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Item;
use App\Models\Law;
use App\Models\Member;
use App\Models\Post;
use App\Models\Question;
use App\Models\User;
use App\Observers\AdminObserver;
use App\Observers\Category\CategoryObserver;
use App\Observers\Item\ItemObserver;
use App\Observers\LawObserver;
use App\Observers\MemberObserver;
use App\Observers\PostObserver;
use App\Observers\QuestionObserver;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        User::observe(UserObserver::class);
        Post::observe(PostObserver::class);
        Member::observe(MemberObserver::class);
        Law::observe(LawObserver::class);
        Question::observe(QuestionObserver::class);
        Admin::observe(AdminObserver::class);
    }
}
