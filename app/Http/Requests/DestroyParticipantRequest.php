<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DestroyParticipantRequest extends FormRequest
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
            'participants_id' => ['required', 'array', 'min:1'],
            'participants_id.*' => ['required', 'integer', 'exists:practical_training_dates,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'participants_id' => '参加者',
            'participants_id.*' => '参加者',
        ];
    }

    public function messages(): array
    {
        return [
            'participants_id.required' => '参加者を1人以上選択してください',
            'participants_id.*.exists' => '選択された参加者が正しくありません',
        ];
    }
}
