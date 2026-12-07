<?php

namespace App\Services\Search;

use App\Models\Law;
use App\Models\Member;
use App\Models\Post;

class SearchService
{

    public function Search($arr){
        $language = in_array(\request()->header('language'),['ar','en','tr']) ? \request()->header('language') : 'en';
        $name = 'name_'.$language;
        $title = 'title_'.$language;
        $description = 'description_'.$language;
        $short_description = 'short_description_'.$language;;

        $res['posts'] = Post::where('open', true)
            ->where(function ($query) use ($title, $description, $arr,$short_description) {
                $query->where($title, 'like', '%' . $arr['search'] . '%')
                    ->orWhere($description, 'like', '%' . $arr['search'] . '%')
                    ->orWhere($short_description, 'like', '%' . $arr['search'] . '%');
            })
            ->get();

        $res['laws'] = Law::where('open', true)
            ->where(function ($query) use ($name, $description, $arr) {
                $query->where($name, 'like', '%' . $arr['search'] . '%')
                    ->orWhere($description, 'like', '%' . $arr['search'] . '%');
            })
            ->get();

        $level = 'level_' . $language;
        $res['members'] = Member::where('open', true)
            ->where(function ($query) use ($name, $description, $level, $arr) {
                $query->where($name, 'like', '%' . $arr['search'] . '%')
                    ->orWhere($description, 'like', '%' . $arr['search'] . '%')
                    ->orWhere($level, 'like', '%' . $arr['search'] . '%')
                    ->orWhere('email', 'like', '%' . $arr['search'] . '%')
                    ->orWhere('phone', 'like', '%' . $arr['search'] . '%');
            })
            ->get();



        return $res;
    }


}
