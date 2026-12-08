<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreparticipantsRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'dates' => ['required', 'array', 'min:1'],
            'dates.*' => ['required', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => '名前',
            'dates' => '日付',
            'dates.*' => '日付',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => '名前は必ず入力してください。',
            'name.max' => '名前は255文字以内で入力してください。',
            'dates.required' => '参加する日付を1つ以上選択してください',
        ];
    }
}
