<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gor_id' => ['required', 'exists:gor,id'],
            'court_id' => ['required', 'exists:courts,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot_ids' => ['required', 'array', 'min:1'],
            'time_slot_ids.*' => ['required', 'integer', 'exists:time_slots,id'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_whatsapp' => ['required', 'string', 'max:30'],
            'customer_email' => ['required', 'email', 'max:150'],
            'activity_type' => ['required', 'string', 'max:120'],
            'participant_count' => ['required', 'integer', 'min:1', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:bank_transfer,qris,cash_on_site,midtrans'],
        ];
    }

    public function messages(): array
    {
        return [
            'time_slot_ids.required' => 'Pilih minimal 1 slot waktu.',
            'booking_date.after_or_equal' => 'Tanggal booking minimal hari ini.',
        ];
    }
}
