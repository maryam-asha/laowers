<?php

namespace App\Http\Requests\Note;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class CreateNoteRequest extends BaseRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone' => 'required|phone:sy',
            'subject' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'phone.phone' => 'the phone must like +9639********'
        ];
    }
}
