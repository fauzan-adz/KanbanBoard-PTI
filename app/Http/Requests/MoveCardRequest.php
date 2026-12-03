<?php

namespace App\Http\Requests;

use App\Enums\CardStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MoveCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('moveCard', $this->route('group'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $groupId = $this->route('group')->id;

        return [
            'board_list_id' => [
                'required',
                Rule::exists('board_lists', 'id')->where('group_id', $groupId),
            ],
            'ordered_card_ids' => ['required', 'array', 'min:1'],
            'ordered_card_ids.*' => [
                'integer',
                Rule::exists('cards', 'id')
                    ->where('group_id', $groupId)
                    ->where('status', CardStatus::Approved->value),
            ],
        ];
    }
}
