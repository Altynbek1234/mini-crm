<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|regex:/^\+[1-9]\d{1,14}$/',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'files.*' => 'nullable|file|mimes:jpeg,png,gif,pdf,doc,docx,txt|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Телефон должен быть в формате E.164 (например: +77071234567)',
            'files.*.max' => 'Each file must not exceed 5MB.',
            'files.*.mimes' => 'Allowed file types: images (jpeg, png, gif), PDF, Word documents, text file'
        ];
    }

}
