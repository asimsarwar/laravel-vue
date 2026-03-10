<?php

namespace App\Http\Requests\Chat;

use Illuminate\Foundation\Http\FormRequest;

class ChatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routeName = $this->route()->getName();

        return match ($routeName) {
            'chat.continue' => [
                'conversation_id' => ['required', 'string'],
                'message' => ['required', 'string', 'max:1000'],
            ],
            default => [
                'message' => ['required', 'string', 'max:1000'],
            ],
        };
    }
}
