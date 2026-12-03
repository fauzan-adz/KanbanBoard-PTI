<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('requestCard', $this->route('group'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('group_id', $this->route('group')->id),
            ],
            'due_date' => ['nullable', 'date'],
        ];
    }
}
