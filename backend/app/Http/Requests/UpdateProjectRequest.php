<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->is_admin;
    }

    protected function prepareForValidation(): void
    {
        $urlFields = ['live_url', 'github_url', 'play_store_url', 'app_store_url', 'download_url'];
        $normalized = [];

        foreach ($urlFields as $field) {
            if (!$this->has($field)) {
                continue;
            }
            $value = $this->input($field);
            if ($value === null || trim((string) $value) === '') {
                $normalized[$field] = null;
                continue;
            }
            $trimmed = trim((string) $value);
            if (!preg_match('~^https?://~i', $trimmed) && !str_starts_with($trimmed, '/')) {
                $trimmed = 'https://' . $trimmed;
            }
            $normalized[$field] = $trimmed;
        }

        if (!empty($normalized)) {
            $this->merge($normalized);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $projectId = $this->route('id') ?? $this->route('project');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('projects', 'slug')->ignore($projectId)],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'project_type' => ['nullable', 'in:web,mobile,fullstack,api,other'],
            'cover_image' => ['nullable'], // can be string (existing) or uploaded file
            'live_url' => ['nullable', 'url', 'max:500'],
            'github_url' => ['nullable', 'url', 'max:500'],
            'play_store_url' => ['nullable', 'url', 'max:500'],
            'app_store_url' => ['nullable', 'url', 'max:500'],
            'download_url' => ['nullable', 'url', 'max:500'],
            'featured' => ['nullable', 'boolean'],
            'status' => ['nullable', 'in:published,draft'],
            'sort_order' => ['nullable', 'integer'],
            'project_date' => ['nullable', 'string', 'max:100'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'technology_ids' => ['nullable', 'array'],
            'technology_ids.*' => ['exists:technologies,id'],
        ];
    }
}
