<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('createCard', $this->route('group'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $groupId = $this->route('group')->id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'board_list_id' => [
                'required',
                Rule::exists('board_lists', 'id')->where('group_id', $groupId),
            ],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('group_id', $groupId),
            ],
            'due_date' => ['nullable', 'date'],
        ];
    }
}
