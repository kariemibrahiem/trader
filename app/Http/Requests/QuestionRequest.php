<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionRequest extends FormRequest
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
            "title" => ["required", "string"],
            "quiz_id" => ["required", "integer", "exists:quizzes,id"],
            "score" => ["required", "integer", "min:1"],
        ];
    }

    protected function update(): array
    {
        return [
            "title" => ["required", "string"],
            "quiz_id" => ["required", "integer", "exists:quizzes,id"],
            "score" => ["required", "integer", "min:1"],
        ];
    }

    public function messages(){
        return [
            "title.required" => trns("title is required"),
            "title.string" => trns("title must be string"),
            "quiz_id.required" => trns("quiz_id is required"),
            "quiz_id.integer" => trns("quiz_id must be integer"),
            "quiz_id.exists" => trns("quiz_id must be exists"),
            "score.required" => trns("score is required"),
            "score.integer" => trns("score must be integer"),
            "score.min" => trns("score must be minimum 1"),
        ];
    }
}