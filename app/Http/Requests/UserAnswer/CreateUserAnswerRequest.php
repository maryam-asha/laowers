<?php

namespace App\Http\Requests\UserAnswer;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CreateUserAnswerRequest extends BaseRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'question_id' => [
                Rule::exists('questions', 'id')->whereNull('deleted_at'),
                'required',
                function ($attribute, $value, $fail) {
                    $answered = DB::table('user_answers')
                        ->where('question_id', $value)
                        ->where('user_id', auth('User')->id()) // Checks if the authenticated user answered
                        ->exists();

                    if ($answered) {
                        $fail('You have already answered this question.');
                    }
                }
            ],
            'answer_id' => [
                Rule::exists('answers', 'id')
                    ->whereNull('deleted_at')
                    ->where('question_id', $this->question_id),
                'required'
            ],
        ];

    }
}
