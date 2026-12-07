<?php

namespace App\Http\Requests\Council;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class DetachCouncilMemberRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'id' => [Rule::exists('councils', 'id')->whereNull('deleted_at'), 'required'],
            'member_id' => [
                'required',
                Rule::exists('members', 'id')->whereNull('deleted_at'),
            ],
        ];
    }
}
