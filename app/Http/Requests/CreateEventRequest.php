<?php

namespace App\Http\Requests;

use App\Enums\EventType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateEventRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}
	
	public function rules(): array
	{
		return [
			'name' => 'required|string|min:3|max:255',
			'description' => 'nullable|string|max:1000',
			'type' => ['required', 'string', Rule::enum(EventType::class)],
			'max_capacity' => 'required|integer|min:1|max:10000',
			'event_date' => 'required|date|after:now',
			'venue' => 'required|string|max:255',
			'price' => 'nullable|numeric|min:0|max:9999.99'
		];
	}
	
	public function messages(): array
	{
		return [
			'name.required' => 'Event adı mütləqdir.',
			'type.required' => 'Event növü seçilməlidir.',
			'type.in' => 'Event növü düzgün seçilməlidir.',
			'max_capacity.required' => 'Maksimum tutum göstərilməlidir.',
			'max_capacity.min' => 'Maksimum tutum ən azı 1 olmalıdır.',
			'event_date.required' => 'Event tarixi seçilməlidir.',
			'event_date.after' => 'Event tarixi gələcəkdə olmalıdır.',
			'venue.required' => 'Məkan göstərilməlidir.'
		];
	}
}