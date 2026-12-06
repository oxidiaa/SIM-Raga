<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() || $this->user()?->isAdminGor();
    }

    public function rules(): array
    {
        $gorId = $this->route('gor')?->id;

        return [
            'code' => ['required', 'string', 'max:30', 'unique:gor,code,' . $gorId],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'status' => ['required', 'in:active,maintenance,inactive'],
            'facilities_summary' => ['nullable', 'string'],
            'maps_embed_url' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'main_image' => ['nullable', 'image', 'max:4096'],
        ];
    }
}
