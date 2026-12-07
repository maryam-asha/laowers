<?php

namespace App\Http\Requests\Member\Concerns;

use App\Models\Council;
use App\Models\Member;
use Illuminate\Validation\Validator;

trait ValidatesCouncilMembership
{
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if ($this->resolvedMemberType() !== 'council') {
                return;
            }

            $council = Council::query()->find($this->resolvedCouncilId());
            if (!$council) {
                $validator->errors()->add('council_id', __('custom.CouncilRequired'));

                return;
            }

            if (!$council->containsDate($this->input('member_at'))) {
                $validator->errors()->add('member_at', __('custom.MemberOutsideCouncilPeriod'));
            }

            if ($council->hasEnded() && $this->input('status') === 'current') {
                $validator->errors()->add('status', __('custom.CouncilMemberMustBeFormer'));
            }
        });
    }

    protected function resolvedMemberType(): string
    {
        if ($this->filled('type')) {
            return (string) $this->input('type');
        }

        return $this->existingMember()->type ?? 'member';
    }

    protected function resolvedCouncilId()
    {
        if ($this->exists('council_id')) {
            return $this->input('council_id');
        }

        return $this->existingMember()->council_id ?? null;
    }

    protected function existingMember(): ?Member
    {
        $id = $this->route('id');
        if (!$id) {
            return null;
        }

        return Member::query()->find($id);
    }
}
