<?php

namespace App\Http\Requests\Post;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowPostsRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'active' => [Rule::in([1,0]),'nullable'],
            'date' => [Rule::in(['d1','d2','d3','w1','w2','m1']),'nullable'],
            'categoryId' => [Rule::exists('categories','id')->whereNull('deleted_at'),'nullable'],
        ];
    }
}
