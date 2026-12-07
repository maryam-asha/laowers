<?php

namespace App\Http\Requests\Question;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class CreateQuestionRequest extends BaseRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'question_ar' => 'required',
            'question_en' => 'required',
            'question_tr' => 'required',
            'answers' => 'required|array|max:3|min:2',
            'answers.*.answer_ar' => 'required',
            'answers.*.answer_en' => 'required',
            'answers.*.answer_tr' => 'required',
        ];
    }
}
