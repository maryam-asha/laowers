<?php

namespace App\Http\Requests\Law;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLawRequest extends BaseRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => [Rule::exists('laws', 'id')->whereNull('deleted_at'), 'required'],
            'name_ar' => [Rule::unique('laws')->whereNull('deleted_at')->ignore($this->id), 'required'],
            'name_en' => [Rule::unique('laws')->whereNull('deleted_at')->ignore($this->id), 'required'],
            'name_tr' => [Rule::unique('laws')->whereNull('deleted_at')->ignore($this->id), 'required'],
            'description_ar' => 'required',
            'description_en' => 'required',
            'description_tr' => 'required',
            'file' => 'nullable|mimes:pdf',
        ];
    }
}
