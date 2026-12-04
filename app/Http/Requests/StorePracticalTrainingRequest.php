<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePracticalTrainingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'number_of_participants' => ['required', 'integer', 'min:1'],
            'application_start_date' => ['required', 'date'],
            'application_end_date' => ['required', 'date', 'after_or_equal:application_start_date'],
            'practical_trainings_start_date' => ['required', 'date'],
            'practical_trainings_end_date' => ['required', 'date', 'after_or_equal:practical_trainings_start_date'],
        ];
    }
}
