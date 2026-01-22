<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExportExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'include_answer_key' => ['required', 'boolean'],
        ];
    }
}
