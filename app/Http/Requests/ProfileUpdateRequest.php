<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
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
       'user_id'       => 'sometimes|exists:users,id|unique:profiles,user_id,' . $this->profile,
        'name'          => 'sometimes|string|max:255',
        'date_of_birth' => 'sometimes|date',
        'image'         => 'sometimes|image|mimes:jpg,jpeg,png,gif|max:2048',
        'address'       => 'sometimes|string|max:255',
        'phone'         => 'sometimes|string|max:20|unique:profiles,phone,' . $this->profile,
        ];
    }
}
