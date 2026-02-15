<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChatRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'message'    => 'required|string|max:10000',
        'session_id' => 'nullable|string|max:255',
        'model'      => 'nullable|string|in:llama-3.3-70b-versatile,llama-3.1-70b-versatile',
        'max_tokens' => 'nullable|integer|min:1|max:32768',
    ];
}


    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'message.required' => 'Pesan tidak boleh kosong',
            'message.max' => 'Pesan terlalu panjang (maksimal 10000 karakter)',
            'model.in' => 'Model tidak valid. Gunakan salah satu model yang tersedia',
            'temperature.numeric' => 'Temperature harus berupa angka',
            'temperature.min' => 'Temperature minimal 0',
            'temperature.max' => 'Temperature maksimal 2',
            'max_tokens.integer' => 'Max tokens harus berupa angka',
            'max_tokens.min' => 'Max tokens minimal 1',
            'max_tokens.max' => 'Max tokens maksimal 32768'
        ];
    }
}
