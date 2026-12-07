<?php

namespace App\Http\Requests\Category;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateCategoryRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name_ar' => [Rule::unique('categories')->whereNull('deleted_at'),'required'],
            'name_en' => [Rule::unique('categories')->whereNull('deleted_at'),'required'],
            'name_tr' => [Rule::unique('categories')->whereNull('deleted_at'),'required'],
        ];
    }
}
