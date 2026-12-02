<?php

namespace App\Http\Requests\Post;

use App\Models\Post;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UpdateRequest extends FormRequest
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
        $post = $this->route('post');
        $postId = $post instanceof Post
            ? $post->getKey()
            : (is_object($post) && isset($post->id) ? $post->id : null);

        $attachmentExistsRule = Rule::exists('post_attachments', 'id');
        if ($postId !== null) {
            $attachmentExistsRule = $attachmentExistsRule->where('post_id', $postId);
        }

        return [
            'body' => ['nullable', 'string', 'max:20000'],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => [
                'file',
                File::types([
                    'jpg', 'jpeg', 'png', 'webp', 'gif',
                    'pdf', 'mp4', 'mov',
                    'doc', 'docx', 'xls', 'xlsx', 'txt', 'csv', 'zip',
                ])->max(20 * 1024),
            ],
            'deleted_attachments' => ['nullable', 'array'],
            'deleted_attachments.*' => ['string', $attachmentExistsRule],
        ];
    }
}
