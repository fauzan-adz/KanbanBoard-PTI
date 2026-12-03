<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApproveCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('approveCard', $this->route('group'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'board_list_id' => [
                'required',
                Rule::exists('board_lists', 'id')->where('group_id', $this->route('group')->id),
            ],
        ];
    }
}
