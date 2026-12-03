<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bird_class_id' => ['required', 'exists:bird_classes,id'],
            'bird_name' => [
                'required', 'string', 'max:80',
                // satu nama burung hanya boleh didaftarkan sekali oleh peserta yang sama di lomba ini
                Rule::unique('registrations')
                    ->where('event_id', $this->route('event')->id)
                    ->where('user_id', $this->user()->id),
            ],
        ];
    }

    public function messages(): array
    {
        return ['bird_name.unique' => 'Burung dengan nama ini sudah kamu daftarkan di lomba ini.'];
    }
}
