<?php

namespace App\Observers;


use App\Models\Answer;
use App\Models\Question;
use App\Traits\FileTrait;
use Illuminate\Support\Str;

class QuestionObserver
{
    use FileTrait;
    /**
     * Handle the User "created" event.
     */
    public function created(Question $question): void
    {
        $answers = \request()->answers;
        $this->addQuestionAnswers($question->id,$answers);
    }


    private function addQuestionAnswers($id, $answers)
    {
        foreach ($answers as $answer){
            Answer::create([
                'question_id' => $id,
                'answer_ar' => $answer['answer_ar'],
                'answer_en' => $answer['answer_en'],
                'answer_tr' => $answer['answer_tr']
            ]);
        }
    }



    /**
     * Handle the User "updated" event.
     */
    public function updating(Question $question): void
    {

        //

    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(Question $question): void
    {
        $question->Answers()->delete();
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(Question $question): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(Question $question): void
    {
        //
    }



}
