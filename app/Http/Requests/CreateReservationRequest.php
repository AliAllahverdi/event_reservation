<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateReservationRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}
	
	public function rules(): array
	{
		return [
			'event_id' => [
				'required',
				'integer',
				Rule::exists('events', 'id')->where(function ($query) {
					return $query->where('status', 'active');
				})
			],
			'seat_ids' => [
				'required',
				'array',
				'min:1',
				'max:10'
			],
			'seat_ids.*' => [
				'required',
				'integer',
				'exists:seats,id'
			],
			'first_name' => [
				'required',
				'string',
				'min:2',
				'max:50',
				'regex:/^[a-zA-ZəçğıöşüƏÇĞIİÖŞÜ\s]+$/'
			],
			'last_name' => [
				'required',
				'string',
				'min:2',
				'max:50',
				'regex:/^[a-zA-ZəçğıöşüƏÇĞIİÖŞÜ\s]+$/'
			],
			'phone' => [
				'required',
				'string',
				'regex:/^(\+994|0)(50|51|55|70|77|99)[0-9]{7}$/'
			],
			'id_number' => [
				'required',
				'string',
				'regex:/^[A-Z]{2}[0-9]{7}$|^[0-9]{7}[A-Z]{2}$/'
			]
		];
	}
	
	public function messages(): array
	{
		return [
			'event_id.required' => 'Event seçilməlidir.',
			'event_id.exists' => 'Seçilən event mövcud deyil və ya aktiv deyil.',
			'seat_ids.required' => 'Ən azı bir yer seçilməlidir.',
			'seat_ids.min' => 'Ən azı bir yer seçilməlidir.',
			'seat_ids.max' => 'Maksimum 10 yer seçə bilərsiniz.',
			'seat_ids.*.exists' => 'Seçilən yerlərdən biri mövcud deyil.',
			'first_name.required' => 'Ad mütləqdir.',
			'first_name.min' => 'Ad ən azı 2 hərfdən ibarət olmalıdır.',
			'first_name.regex' => 'Ad yalnız hərflərdən ibarət ola bilər.',
			'last_name.required' => 'Soyad mütləqdir.',
			'last_name.min' => 'Soyad ən azı 2 hərfdən ibarət olmalıdır.',
			'last_name.regex' => 'Soyad yalnız hərflərdən ibarət ola bilər.',
			'phone.required' => 'Telefon nömrəsi mütləqdir.',
			'phone.regex' => 'Telefon nömrəsi düzgün formatda daxil edilməlidir. (+994501234567)',
			'id_number.required' => 'Şəxsiyyət sənədi nömrəsi mütləqdir.',
			'id_number.regex' => 'Şəxsiyyət sənədi nömrəsi düzgün formatda daxil edilməlidir.'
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
