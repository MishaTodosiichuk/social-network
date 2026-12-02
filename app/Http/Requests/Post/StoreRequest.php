<?php

namespace App\Http\Requests\Post;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:10000'],
            'files' => ['nullable', 'array', 'max:10'],
            'group_id' => [
                'nullable',
                'uuid',
                Rule::exists('groups', 'uuid')->whereNull('deleted_at'),
            ],
            'files.*' => [
                'file',
                File::types([
                    'jpg', 'jpeg', 'png', 'webp', 'gif',
                    'pdf', 'mp4', 'mov',
                    'doc', 'docx', 'xls', 'xlsx', 'txt', 'csv', 'zip',
                ])->max(20 * 1024),
            ],
        ];
    }
}
