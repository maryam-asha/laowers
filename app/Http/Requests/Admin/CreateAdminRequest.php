<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateAdminRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'email' => [Rule::unique('admins')->whereNull('deleted_at'),'required','email'],
            'password' => 'required|min:8|confirmed',
            'permissions' => 'array|required',
            'permissions.*' => [Rule::exists('permissions','id'),'required','distinct'],
        ];
    }
}
