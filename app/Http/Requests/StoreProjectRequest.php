<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Project::class) === true;
    }

    protected function prepareForValidation(): void
    {
        // Multipart submissions omit empty arrays.
        $this->mergeIfMissing(['technologies' => [], 'is_published' => true, 'is_featured' => false]);
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        $link = ['nullable', 'string', 'max:2048', 'url:http,https', 'not_regex:~^https?://[^/?#]*@~i'];

        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:60'],
            'project_url' => $link,
            'github_url' => $link,
            'technologies' => ['present', 'array', 'list', 'max:16'],
            'technologies.*' => ['required', 'string', 'max:40', 'distinct:ignore_case'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=4096,max_height=4096'],
            'is_featured' => ['required', 'boolean'],
            'is_published' => ['required', 'boolean'],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }
}
