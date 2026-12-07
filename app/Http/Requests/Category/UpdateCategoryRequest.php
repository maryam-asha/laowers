<?php

namespace App\Http\Requests\Category;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => [Rule::exists('categories','id')->whereNull('deleted_at'),'required'],
            'name_ar' => [Rule::unique('categories')->whereNull('deleted_at')->ignore($this->id),'required'],
            'name_en' => [Rule::unique('categories')->whereNull('deleted_at')->ignore($this->id),'required'],
            'name_tr' => [Rule::unique('categories')->whereNull('deleted_at')->ignore($this->id),'required'],
        ];
    }
}
