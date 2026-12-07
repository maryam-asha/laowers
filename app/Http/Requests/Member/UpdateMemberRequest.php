<?php

namespace App\Http\Requests\Member;

use App\Http\Requests\BaseRequest;
use App\Http\Requests\Member\Concerns\ValidatesCouncilMembership;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends BaseRequest
{
    use ValidatesCouncilMembership;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => [Rule::exists('members','id')->whereNull('deleted_at'),'required'],
            'position_id' => [Rule::exists('positions', 'id'), 'required'],
            'type' => ['nullable', Rule::in(['member', 'council', 'committee'])],
            'council_id' => ['nullable', 'required_if:type,council', Rule::exists('councils', 'id')->whereNull('deleted_at')],
            'status' => ['nullable', Rule::in(['current', 'former'])],
            'name_ar' => 'required',
            'name_en' => 'required',
            'name_tr' => 'required',
            'level_ar' => 'required',
            'level_en' => 'required',
            'level_tr' => 'required',
            'email' => [Rule::unique('members')->whereNull('deleted_at')->ignore($this->id), 'nullable', 'email'],
            'phone' => [Rule::unique('members')->whereNull('deleted_at')->ignore($this->id), 'nullable', 'phone:sy'],
            'image' => 'nullable|image',
            'member_at' => 'required|date|before_or_equal:today',
            'description_ar' => 'required',
            'description_en' => 'required',
            'description_tr' => 'required'
        ];
    }
}
