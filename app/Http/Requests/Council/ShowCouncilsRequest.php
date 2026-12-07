<?php

namespace App\Http\Requests\Council;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ShowCouncilsRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'active' => [Rule::in([1, 0]), 'nullable'],
            'period' => [Rule::in(['current', 'former']), 'nullable'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'sort' => [Rule::in(['desc', 'asc']), 'nullable'],
        ];
    }
}
