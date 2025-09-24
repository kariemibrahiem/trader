<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuizRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return $this->isMethod('put') ? $this->update() : $this->store();
    }

    protected function store(): array
    {
        return [
            'title' => 'required|array',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'education_level_id' => 'required|exists:education_levels,id',
            'academic_year' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'teacher_id' => 'required|exists:teachers,id',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'time_limit' => 'required|integer|min:1',
            'date' => 'required|date|after_or_equal:today',
        ];
    }

    protected function update(): array
    {
        return [
            'title' => 'sometimes|array',
            'title.ar' => 'sometimes|required|string|max:255',
            'title.en' => 'sometimes|required|string|max:255',
            'subject_id' => 'sometimes|required|exists:subjects,id',
            'education_level_id' => 'sometimes|required|exists:education_levels,id',
            'academic_year' => 'sometimes|required|string|max:255',
            'start_time' => 'sometimes|required|date_format:H:i',
            'teacher_id' => 'sometimes|required|exists:teachers,id',
            'end_time' => 'sometimes|required|date_format:H:i|after:start_time',
            'time_limit' => 'sometimes|required|integer|min:1',
            'date' => 'sometimes|required|date|after_or_equal:today',
        ];
    }

    public function messages()
    {
        return [
            'title.ar.required' => trns('The title in Arabic is required.'),
            'title.en.required' => trns('The title in English is required.'),
            'title.ar.string' => trns('The Arabic title must be a string.'),
            'title.en.string' => trns('The English title must be a string.'),
            'title.ar.max' => trns('The Arabic title may not be greater than 255 characters.'),
            'title.en.max' => trns('The English title may not be greater than 255 characters.'),

            'subject_id.required' => trns('The subject is required.'),
            'subject_id.exists' => trns('The selected subject does not exist.'),

            'education_level_id.required' => trns('The education level is required.'),
            'education_level_id.exists' => trns('The selected education level does not exist.'),

            'academic_year.required' => trns('The academic year is required.'),
            'academic_year.string' => trns('The academic year must be a string.'),
            'academic_year.max' => trns('The academic year may not be greater than 255 characters.'),

            'start_time.required' => trns('The start time is required.'),
            'start_time.date_format' => trns('The start time does not match the format H:i.'),

            'teacher_id.required' => trns('The teacher is required.'),
            'teacher_id.exists' => trns('The selected teacher does not exist.'),

            'end_time.required' => trns('The end time is required.'),
            'end_time.date_format' => trns('The end time does not match the format H:i.'),
            'end_time.after' => trns('The end time must be after start time.'),

            'time_limit.required' => trns('The time limit is required.'),
            'time_limit.integer' => trns('The time limit must be an integer.'),
            'time_limit.min' => trns('The time limit must be at least 1.'),

            'date.required' => trns('The date is required.'),
            'date.date' => trns('The date is not valid.'),
            'date.after_or_equal' => trns('The date must be today or later.'),
        ];
    }
}
