<?php

namespace App\Http\Requests\Comment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'post_id' => ['required', 'string', 'uuid', Rule::exists('posts', 'uuid')],
            'comment' => ['required', 'string', 'max:10000'],
            'parent_id' => ['nullable', 'string', 'uuid', Rule::exists('comments', 'uuid')],
        ];
    }
}
