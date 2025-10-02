<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateReservationRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}
	
	public function rules(): array
	{
		return [
			'event_id' => 'required|integer|exists:events,id',
			'seat_ids' => 'required|array|min:1|max:10',
			'seat_ids.*' => 'required|integer|exists:seats,id',
			'first_name' => 'required|string|min:2|max:50',
			'last_name' => 'required|string|min:2|max:50',
			'phone' => 'required|string',
			'id_number' => 'required|string|min:7|max:10',
		];
	}
	
	protected function prepareForValidation(): void
	{
		if ($this->has('phone')) {
			$phone = preg_replace('/[^0-9+]/', '', $this->phone);
			$this->merge(['phone' => $phone]);
		}
		
		if ($this->has('id_number')) {
			$this->merge(['id_number' => strtoupper($this->id_number)]);
		}
	}
}