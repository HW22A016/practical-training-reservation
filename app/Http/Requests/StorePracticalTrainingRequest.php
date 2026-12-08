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
            'practical_trainings_end_date' => ['required', 'date', 'after_or_equal:practical_trainings_start_date', 'after_or_equal:application_end_date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'タイトル',
            'number_of_participants' => '参加人数',
            'application_start_date' => '募集開始日時',
            'application_end_date' => '募集終了日時',
            'practical_trainings_start_date' => '実習開始日',
            'practical_trainings_end_date' => '実習終了日',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'タイトルは必ず入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'number_of_participants.required' => '参加人数は必ず入力してください。',
            'number_of_participants.min' => '参加人数は1人以上で入力してください。',
            'application_start_date.required' => '募集開始日時は必ず入力してください。',
            'application_end_date.required' => '募集終了日時は必ず入力してください。',
            'application_end_date.after_or_equal' => '募集終了日時は募集開始日以降の日付を選択してください。',
            'practical_trainings_start_date.required' => '実習開始日は必ず入力してください。',
            'practical_trainings_end_date.required' => '実習終了日は必ず入力してください。',
            'practical_trainings_end_date.after_or_equal' => '実習終了日時は実習開始日と募集期間終了時以降の日付を選択してください。',
        ];
    }
}
