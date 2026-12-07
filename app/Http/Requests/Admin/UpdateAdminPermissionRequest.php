<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminPermissionRequest extends BaseRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => [Rule::exists('admins','id')->whereNull('deleted_at')->where('type','subAdmin'),'required'],
            'permissions' => 'array|required',
            'permissions.*' => [Rule::exists('permissions','id'),'required','distinct'],
        ];
    }
}
