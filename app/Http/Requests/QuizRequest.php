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
        if ($this->isMethod('put')) {
            return $this->update();
        } else {
            return $this->store();
        }
    }

    protected function store(): array
    {
        return [
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'education_level_id'    => 'required|exists:education_levels,id',
            'academic_year' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            "teacher_id"    => 'required|exists:teachers,id',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'time_limit' => 'required|integer|min:1',
            'date' => 'required|date|after_or_equal:today',
        ];
    }

    protected function update(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'subject_id' => 'sometimes|required|exists:subjects,id',
            'education_level_id'    => 'sometimes|required|exists:education_levels,id',
            'academic_year' => 'sometimes|required|string|max:255',
            'start_time' => 'sometimes|required|date_format:H:i',
            "teacher_id"    => 'sometimes|required|exists:teachers,id',
            'end_time' => 'sometimes|required|date_format:H:i|after:start_time',
            'time_limit' => 'sometimes|required|integer|min:1',
            'date' => 'sometimes|required|date|after_or_equal:today',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => trns('The title is required.'),
            'title.string' => trns('The title must be a string.'),
            'title.max' => trns('The title may not be greater than 255 characters.'),
            'subject_id.required' => trns('The subject_id is required.'),
            'subject_id.exists' => trns('The selected subject_id does not exist.'),
            'education_level_id.required' => trns('The education_level_id is required.'),
            'education_level_id.exists' => trns('The selected education_level_id does not exist.'),
            'academic_year.required' => trns('The academic_year is required.'),
            'academic_year.string' => trns('The academic_year must be a string.'),
            'academic_year.max' => trns('The academic_year may not be greater than 255 characters.'),
            'start_time.required' => trns('The start_time is required.'),
            'start_time.date_format' => trns('The start_time does not match the format H:i.'),
            'teacher_id.required' => trns('The teacher_id is required.'),
            'teacher_id.exists' => trns('The selected teacher_id does not exist.'),
            'end_time.required' => trns('The end_time is required.'),
            'end_time.date_format' => trns('The end_time does not match the format H:i.'),
            'end_time.after' => trns('The end_time must be a time after start_time.'),
            'time_limit.required' => trns('The time_limit is required.'),
            'time_limit.integer' => trns('The time_limit must be an integer.'),
            'time_limit.min' => trns('The time_limit must be at least 1.'),
            'date.required' => trns('The date is required.'),
            'date.date' => trns('The date is not a valid date.'),
            'date.after_or_equal' => trns('The date must be a date after or equal to today.'),
        ];
    }
}