<?php

namespace App\Http\Requests\Setting;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreateSettingRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $type = $this->type;
        return [
            'type' => ['required', Rule::in(['phone', 'email'])],
            'value' => [Rule::unique('settings')->whereNull('deleted_at'),
                'required',
                function ($attribute, $value, $fail) use ($type) {
                    if ($type === 'phone') {
                        $rules = ['phone:sy'];
                    } elseif ($type === 'email') {
                        $rules = ['email'];
                    }

                    $validator = Validator::make([$attribute => $value], [$attribute => $rules]);

                    if ($validator->fails()) {
                        $fail('The ' . $type . ' is invalid.');
                    }
                },
            ],
        ];
    }
}
