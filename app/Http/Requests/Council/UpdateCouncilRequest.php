<?php

namespace App\Http\Requests\Council;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateCouncilRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'id' => [Rule::exists('councils', 'id')->whereNull('deleted_at'), 'required'],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'president_id' => [
                'nullable',
                Rule::exists('members', 'id')->whereNull('deleted_at'),
                'different:secretary_id',
            ],
            'secretary_id' => [
                'nullable',
                Rule::exists('members', 'id')->whereNull('deleted_at'),
                'different:president_id',
            ],
            'member_ids' => 'nullable|array',
            'member_ids.*' => [
                Rule::exists('members', 'id')->whereNull('deleted_at'),
            ],
        ];
    }
}
