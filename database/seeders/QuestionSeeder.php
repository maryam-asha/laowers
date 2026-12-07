<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'question_ar' => 'ما الهدف الأساسي لنقابة المحامين؟',
                'question_en' => 'What is the main purpose of the Bar Association?',
                'question_tr' => 'Baronun temel amacı nedir?',
                'open' => true,
                'answers' => [
                    [
                        'answer_ar' => 'رعاية شؤون المحامين والدفاع عن العدالة',
                        'answer_en' => 'Serving lawyers and upholding justice',
                        'answer_tr' => 'Avukatlara hizmet etmek ve adaleti korumak',
                    ],
                    [
                        'answer_ar' => 'تحصيل الضرائب فقط',
                        'answer_en' => 'Collecting taxes only',
                        'answer_tr' => 'Sadece vergi toplamak',
                    ],
                    [
                        'answer_ar' => 'إدارة المحاكم',
                        'answer_en' => 'Managing the courts',
                        'answer_tr' => 'Mahkemeleri yönetmek',
                    ],
                ],
            ],
            [
                'question_ar' => 'متى يُعتبر عضو المجلس قديماً؟',
                'question_en' => 'When is a council member considered former?',
                'question_tr' => 'Bir kurul üyesi ne zaman eski sayılır?',
                'open' => true,
                'answers' => [
                    [
                        'answer_ar' => 'بعد انتهاء فترة المجلس',
                        'answer_en' => 'After the council term ends',
                        'answer_tr' => 'Kurul süresi bittikten sonra',
                    ],
                    [
                        'answer_ar' => 'عند تسجيل العضوية فقط',
                        'answer_en' => 'Only when membership is registered',
                        'answer_tr' => 'Sadece üyelik kaydı yapıldığında',
                    ],
                ],
            ],
        ];

        foreach ($items as $item) {
            $answers = $item['answers'];
            unset($item['answers']);

            $question = Question::withoutEvents(function () use ($item) {
                return Question::query()->updateOrCreate(
                    ['question_en' => $item['question_en']],
                    $item
                );
            });

            foreach ($answers as $answer) {
                Answer::query()->firstOrCreate(
                    [
                        'question_id' => $question->id,
                        'answer_en' => $answer['answer_en'],
                    ],
                    $answer
                );
            }
        }
    }
}
