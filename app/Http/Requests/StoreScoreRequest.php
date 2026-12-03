<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'suara' => ['required', 'integer', 'between:1,100'],
            'irama' => ['required', 'integer', 'between:1,100'],
            'durasi' => ['required', 'integer', 'between:1,100'],
            'gaya' => ['required', 'integer', 'between:1,100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
