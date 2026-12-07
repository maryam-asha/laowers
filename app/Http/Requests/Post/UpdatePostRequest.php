<?php

namespace App\Http\Requests\Post;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => [Rule::exists('posts','id')->whereNull('deleted_at'),'required'],
            'location_id' => [Rule::exists('locations','id'), 'required'],
            'title_ar' => [Rule::unique('posts')->whereNull('deleted_at')->ignore($this->id), 'required'],
            'title_en' => [Rule::unique('posts')->whereNull('deleted_at')->ignore($this->id), 'required'],
            'title_tr' => [Rule::unique('posts')->whereNull('deleted_at')->ignore($this->id), 'required'],
            'description_ar' => ['required'],
            'description_en' => ['required'],
            'description_tr' => ['required'],
            'categories' => ['required','array'],
            'categories.*' => [Rule::exists('categories','id')->whereNull('deleted_at')->where('open',true),'required','distinct'],
            'short_description_ar' => ['required'],
            'short_description_en' => ['required'],
            'short_description_tr' => ['required'],
            'primary_image' => 'nullable|mimes:jpeg,png,jpg,gif',
            'media.*' => 'mimes:jpeg,png,jpg,gif,mp4,mov,avi|nullable',
            'media' => ['nullable ', 'array', function ($attribute, $value, $fail) {
                    $images = array_filter($value, fn($file) => in_array($file->getClientOriginalExtension(), ['jpeg', 'png', 'jpg', 'gif']));
                $videos = array_filter($value, fn($file) => in_array($file->getClientOriginalExtension(), ['mp4', 'mov', 'avi']));

                if (count($videos) > 1) {
                    $fail('Only one video is allowed.');
                } elseif (count($videos) === 1 && count($images) > 0) {
                    $fail('You cannot upload both images and videos.');
                } elseif (count($images) > 10) {
                    $fail('You can upload a maximum of 10 images.');
                }
            }],
            'url' => 'nullable|url',
        ];
    }
}
