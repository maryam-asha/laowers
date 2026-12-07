<?php

namespace Database\Seeders;

use App\Models\Council;
use App\Models\Member;
use App\Models\Position;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $president = Position::query()->where('name_en', 'Bar President')->value('id');
        $vice = Position::query()->where('name_en', 'Vice President')->value('id');
        $secretary = Position::query()->where('name_en', 'Secretary')->value('id');
        $councilMember = Position::query()->where('name_en', 'Council Member')->value('id');
        $committeeMember = Position::query()->where('name_en', 'Committee Member')->value('id');
        $lawyer = Position::query()->where('name_en', 'Lawyer')->value('id');

        $currentCouncil = Council::query()
            ->whereDate('start_date', Carbon::today()->subMonths(6)->toDateString())
            ->whereDate('end_date', Carbon::today()->addYears(2)->toDateString())
            ->first()
            ?? Council::query()->whereDate('end_date', '>=', Carbon::today()->toDateString())->orderByDesc('id')->first();

        $formerCouncil = Council::query()
            ->whereDate('end_date', '<', Carbon::today()->toDateString())
            ->orderByDesc('end_date')
            ->first();

        $members = [
            [
                'position_id' => $lawyer,
                'type' => 'member',
                'council_id' => null,
                'status' => null,
                'name_ar' => 'أحمد الحسن',
                'name_en' => 'Ahmad Al-Hassan',
                'name_tr' => 'Ahmed El-Hassan',
                'level_ar' => 'أ',
                'level_en' => 'A',
                'level_tr' => 'A',
                'email' => 'ahmad.member@example.com',
                'phone' => '+963911111111',
                'image' => null,
                'member_at' => Carbon::today()->subYears(5)->toDateString(),
                'description_ar' => 'محامٍ في القضايا المدنية والتجارية.',
                'description_en' => 'Lawyer specializing in civil and commercial cases.',
                'description_tr' => 'Medeni ve ticari davalarda uzman avukat.',
                'open' => true,
            ],
            [
                'position_id' => $committeeMember,
                'type' => 'committee',
                'council_id' => null,
                'status' => null,
                'name_ar' => 'سارة الخطيب',
                'name_en' => 'Sara Al-Khatib',
                'name_tr' => 'Sara El-Hatib',
                'level_ar' => 'ب',
                'level_en' => 'B',
                'level_tr' => 'B',
                'email' => 'sara.committee@example.com',
                'phone' => '+963922222222',
                'image' => null,
                'member_at' => Carbon::today()->subYears(2)->toDateString(),
                'description_ar' => 'عضوة لجنة الشؤون المهنية.',
                'description_en' => 'Member of the professional affairs committee.',
                'description_tr' => 'Mesleki işler komitesi üyesi.',
                'open' => true,
            ],
            [
                'position_id' => $president,
                'type' => 'council',
                'council_id' => $currentCouncil?->id,
                'status' => 'current',
                'name_ar' => 'محمود النجار',
                'name_en' => 'Mahmoud Al-Najjar',
                'name_tr' => 'Mahmud El-Neccar',
                'level_ar' => 'أ',
                'level_en' => 'A',
                'level_tr' => 'A',
                'email' => 'mahmoud.council@example.com',
                'phone' => '+963933333333',
                'image' => null,
                'member_at' => $currentCouncil?->start_date?->toDateString() ?? Carbon::today()->subMonths(6)->toDateString(),
                'description_ar' => 'رئيس مجلس النقابة الحالي.',
                'description_en' => 'President of the current bar council.',
                'description_tr' => 'Güncel kurul başkanı.',
                'open' => true,
            ],
            [
                'position_id' => $vice,
                'type' => 'council',
                'council_id' => $currentCouncil?->id,
                'status' => 'current',
                'name_ar' => 'ليلى منصور',
                'name_en' => 'Laila Mansour',
                'name_tr' => 'Leyla Mansur',
                'level_ar' => 'أ',
                'level_en' => 'A',
                'level_tr' => 'A',
                'email' => 'laila.council@example.com',
                'phone' => '+963944444444',
                'image' => null,
                'member_at' => Carbon::today()->subMonths(5)->toDateString(),
                'description_ar' => 'نائبة الرئيس في المجلس الحالي.',
                'description_en' => 'Vice President in the current council.',
                'description_tr' => 'Güncel kurulun başkan yardımcısı.',
                'open' => true,
            ],
            [
                'position_id' => $secretary,
                'type' => 'council',
                'council_id' => $currentCouncil?->id,
                'status' => 'current',
                'name_ar' => 'رامي عبيد',
                'name_en' => 'Rami Obeid',
                'name_tr' => 'Rami Ubeyd',
                'level_ar' => 'ب',
                'level_en' => 'B',
                'level_tr' => 'B',
                'email' => 'rami.council@example.com',
                'phone' => '+963955555555',
                'image' => null,
                'member_at' => Carbon::today()->subMonths(4)->toDateString(),
                'description_ar' => 'أمين سر المجلس الحالي.',
                'description_en' => 'Secretary of the current council.',
                'description_tr' => 'Güncel kurulun sekreteri.',
                'open' => true,
            ],
            [
                'position_id' => $councilMember,
                'type' => 'council',
                'council_id' => $formerCouncil?->id,
                'status' => 'former',
                'name_ar' => 'خالد يوسف',
                'name_en' => 'Khaled Youssef',
                'name_tr' => 'Halid Yusuf',
                'level_ar' => 'ب',
                'level_en' => 'B',
                'level_tr' => 'B',
                'email' => 'khaled.former@example.com',
                'phone' => '+963966666666',
                'image' => null,
                'member_at' => Carbon::today()->subYears(3)->toDateString(),
                'description_ar' => 'عضو في المجلس السابق.',
                'description_en' => 'Member of the previous council.',
                'description_tr' => 'Önceki kurul üyesi.',
                'open' => true,
            ],
        ];

        foreach ($members as $member) {
            Member::query()->updateOrCreate(
                ['email' => $member['email']],
                $member
            );
        }
    }
}
