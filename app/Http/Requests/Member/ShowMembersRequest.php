<?php

namespace App\Http\Requests\Member;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowMembersRequest extends BaseRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'active' => [Rule::in([1,0]),'nullable'],
            'type' => ['nullable', Rule::in(['member', 'council', 'committee'])],
            'status' => ['nullable', Rule::in(['current', 'former'])],
            'council_id' => ['nullable', Rule::exists('councils', 'id')->whereNull('deleted_at')],
        ];
    }
}
