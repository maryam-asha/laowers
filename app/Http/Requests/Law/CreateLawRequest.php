<?php

namespace App\Http\Requests\Law;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateLawRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name_ar' => [Rule::unique('laws')->whereNull('deleted_at'), 'required'],
            'name_en' => [Rule::unique('laws')->whereNull('deleted_at'), 'required'],
            'name_tr' => [Rule::unique('laws')->whereNull('deleted_at'), 'required'],
            'description_ar' => 'required',
            'description_en' => 'required',
            'description_tr' => 'required',
            'file' => 'required|mimes:pdf',
        ];
    }
}
