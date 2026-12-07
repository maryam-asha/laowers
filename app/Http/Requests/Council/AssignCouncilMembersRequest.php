<?php

namespace App\Http\Requests\Council;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class AssignCouncilMembersRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'id' => [Rule::exists('councils', 'id')->whereNull('deleted_at'), 'required'],
            'members' => 'required|array|min:1',
            'members.*.member_id' => [
                'required',
                Rule::exists('members', 'id')->whereNull('deleted_at'),
            ],
            'members.*.position_id' => [
                'nullable',
                Rule::exists('positions', 'id'),
            ],
        ];
    }
}
