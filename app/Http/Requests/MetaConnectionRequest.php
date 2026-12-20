<?php

namespace App\Http\Requests;

use App\Models\MetaConnection;
use Illuminate\Foundation\Http\FormRequest;

class MetaConnectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'platform' => ['required', 'string', 'in:'.implode(',', MetaConnection::PLATFORMS)],
            'name' => ['nullable', 'string', 'max:255'],
            'page_id' => ['nullable', 'string', 'max:255'],
            'waba_id' => ['nullable', 'string', 'max:255'],
            'phone_number_id' => ['nullable', 'string', 'max:255'],
            'access_token' => [$this->isMethod('post') ? 'required' : 'nullable', 'string'],
            'token_expires_at' => ['nullable', 'date'],
            'active' => ['nullable', 'boolean'],
        ];
    }
}
