<?php

namespace App\Services\Council;

use App\Exceptions\ValidationException;
use App\Http\Requests\Council\ShowCouncilsRequest;
use App\Models\Council;
use App\Models\Member;
use App\Models\Position;
use App\Services\BaseService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CouncilService extends BaseService
{
    public function __construct(Council $model)
    {
        $this->model = $model;
    }

    public function getAllPagination($where = [])
    {
        Council::syncExpiredMemberStatuses();

        $data = app(ShowCouncilsRequest::class)->validated();
        $search = \request()->input('search');
        $isPublic = \request()->route()?->getPrefix() === 'api/user';

        if ($isPublic) {
            $where['open'] = true;
        } elseif (\array_key_exists('active', \request()->toArray())) {
            $where['open'] = $data['active'];
        }

        $query = Council::query()
            ->with(['President.Position', 'Secretary.Position'])
            ->withCount('CouncilMembers')
            ->where($where);

        if (($data['period'] ?? null) === 'current') {
            $today = Carbon::today()->toDateString();
            $query->whereDate('start_date', '<=', $today)->whereDate('end_date', '>=', $today);
        }

        if (($data['period'] ?? null) === 'former') {
            $query->whereDate('end_date', '<', Carbon::today()->toDateString());
        }

        if (!empty($data['from_date']) && !empty($data['to_date'])) {
            $query->whereDate('start_date', '<=', $data['to_date'])
                ->whereDate('end_date', '>=', $data['from_date']);
        } elseif (!empty($data['from_date'])) {
            $query->whereDate('end_date', '>=', $data['from_date']);
        } elseif (!empty($data['to_date'])) {
            $query->whereDate('start_date', '<=', $data['to_date']);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereDate('start_date', 'like', '%' . $search . '%')
                    ->orWhereDate('end_date', 'like', '%' . $search . '%')
                    ->orWhereHas('CouncilMembers', function ($memberQuery) use ($search) {
                        $language = in_array(\request()->header('language'), ['ar', 'en', 'tr']) ? \request()->header('language') : 'en';
                        $memberQuery->where('name_' . $language, 'like', '%' . $search . '%');
                    });
            });
        }

        $sort = ($data['sort'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $query->orderBy('start_date', $sort)->orderBy('id', $sort);

        $perPage = \request()->header('perPage') ?? 10;
        if ((string) $perPage === '0') {
            $items = $query->get();

            return [
                'data' => $items,
                'per_page' => $items->count(),
                'total' => $items->count(),
                'current_page' => 1,
                'last_page' => 1,
            ];
        }

        return $query->paginate($perPage)->toArray();
    }

    public function getOne($id)
    {
        Council::syncExpiredMemberStatuses();

        $query = $this->model::with([
            'CouncilMembers.Position',
            'President.Position',
            'Secretary.Position',
        ]);

        if (\request()->route()?->getPrefix() === 'api/user') {
            $query->where('open', true);
        }

        return $query->find($id);
    }

    public function create($data)
    {
        return DB::transaction(function () use ($data) {
            $council = $this->model::create([
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'open' => true,
            ]);

            $this->attachCouncilMember(
                $council,
                (int) $data['president_id'],
                $this->positionIdByEnglishName('Bar President')
            );

            $this->attachCouncilMember(
                $council,
                (int) $data['secretary_id'],
                $this->positionIdByEnglishName('Secretary')
            );

            foreach ($data['member_ids'] ?? [] as $memberId) {
                if (in_array((int) $memberId, [(int) $data['president_id'], (int) $data['secretary_id']], true)) {
                    continue;
                }

                $this->attachCouncilMember(
                    $council,
                    (int) $memberId,
                    $this->positionIdByEnglishName('Council Member')
                );
            }

            Council::syncExpiredMemberStatuses();

            return $this->getOne($council->id);
        });
    }

    public function update($id, $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $council = $this->model::find($id);
            $start = $data['start_date'];
            $end = $data['end_date'];

            $outside = $council->CouncilMembers()
                ->where(function ($query) use ($start, $end) {
                    $query->whereDate('member_at', '<', $start)
                        ->orWhereDate('member_at', '>', $end);
                })
                ->exists();

            if ($outside) {
                throw new ValidationException(__('custom.CouncilPeriodExcludesMembers'));
            }

            $council->update([
                'start_date' => $start,
                'end_date' => $end,
            ]);

            if (!empty($data['president_id'])) {
                $this->attachCouncilMember(
                    $council,
                    (int) $data['president_id'],
                    $this->positionIdByEnglishName('Bar President')
                );
            }

            if (!empty($data['secretary_id'])) {
                $this->attachCouncilMember(
                    $council,
                    (int) $data['secretary_id'],
                    $this->positionIdByEnglishName('Secretary')
                );
            }

            foreach ($data['member_ids'] ?? [] as $memberId) {
                $this->attachCouncilMember(
                    $council,
                    (int) $memberId,
                    $this->positionIdByEnglishName('Council Member')
                );
            }

            Council::syncExpiredMemberStatuses();

            return $this->getOne($council->id);
        });
    }

    public function assignMembers($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $council = $this->model::find($id);
            $defaultPosition = $this->positionIdByEnglishName('Council Member');

            foreach ($data['members'] as $item) {
                $this->attachCouncilMember(
                    $council,
                    (int) $item['member_id'],
                    !empty($item['position_id']) ? (int) $item['position_id'] : $defaultPosition
                );
            }

            Council::syncExpiredMemberStatuses();

            return $this->getOne($council->id);
        });
    }

    public function detachMember($id, int $memberId)
    {
        $member = Member::query()
            ->where('id', $memberId)
            ->where('council_id', $id)
            ->where('type', 'council')
            ->first();

        if (!$member) {
            throw new ValidationException(__('custom.CouncilMemberNotFound'));
        }

        $member->update([
            'type' => 'member',
            'council_id' => null,
            'status' => null,
        ]);

        return $this->getOne($id);
    }

    public function delete($id)
    {
        $council = $this->model::withCount('CouncilMembers')->find($id);
        if ($council->council_members_count > 0) {
            throw new ValidationException(__('custom.CouncilHasMembers'));
        }

        return $council->delete();
    }

    public function closeOpenCouncil($id)
    {
        $object = $this->model::find($id);
        $object->update(['open' => !$object->open]);

        return $object;
    }

    private function attachCouncilMember(Council $council, int $memberId, ?int $positionId = null): Member
    {
        $member = Member::query()->find($memberId);
        if (!$member) {
            throw new ValidationException(__('custom.Not found'));
        }

        $memberAt = Carbon::parse($member->member_at ?? Carbon::today());
        if (!$council->containsDate($memberAt)) {
            $memberAt = Carbon::parse($council->start_date);
            if (Carbon::today()->lt($memberAt)) {
                $memberAt = Carbon::today();
            }
            if (!$council->containsDate($memberAt)) {
                throw new ValidationException(__('custom.MemberOutsideCouncilPeriod'));
            }
        }

        $status = $council->hasEnded() ? 'former' : 'current';
        $exclusivePositions = [
            $this->positionIdByEnglishName('Bar President'),
            $this->positionIdByEnglishName('Secretary'),
        ];

        if ($positionId && in_array($positionId, $exclusivePositions, true)) {
            $fallback = $this->positionIdByEnglishName('Council Member');
            Member::query()
                ->where('council_id', $council->id)
                ->where('type', 'council')
                ->where('position_id', $positionId)
                ->where('id', '!=', $memberId)
                ->update(['position_id' => $fallback]);
        }

        $payload = [
            'type' => 'council',
            'council_id' => $council->id,
            'status' => $status,
            'member_at' => $memberAt->toDateString(),
        ];

        if ($positionId) {
            $payload['position_id'] = $positionId;
        }

        $member->update($payload);

        return $member->fresh();
    }

    private function positionIdByEnglishName(string $name): ?int
    {
        return Position::query()->where('name_en', $name)->value('id');
    }
}
