<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,customer',
            'status'   => 'required|in:active,inactive',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:500',
            'photo'    => 'nullable|image|max:2048',
        ];
    }
}
