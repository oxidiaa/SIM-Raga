<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourtRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() || $this->user()?->isAdminGor();
    }

    public function rules(): array
    {
        $courtId = $this->route('court')?->id;

        return [
            'gor_id' => ['required', 'exists:gor,id'],
            'sport_category_id' => ['required', 'exists:sport_categories,id'],
            'code' => ['required', 'string', 'max:40', 'unique:courts,code,' . $courtId],
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'floor_type' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,maintenance,inactive'],
            'description' => ['nullable', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
