<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Seat extends Model
{
	protected $fillable = [
		'seat_number',
		'row_number',
		'section',
		'seat_type'
	];
	
	public function events(): BelongsToMany
	{
		return $this->belongsToMany(Event::class, 'event_seats')
			->withPivot('status')
			->withTimestamps();
	}
	
	public function reservations(): HasMany
	{
		return $this->hasMany(Reservation::class);
	}
	
	public function getFullSeatNumberAttribute(): string
	{
		return $this->section ?
			"{$this->section}-{$this->row_number}-{$this->seat_number}" :
			"{$this->row_number}-{$this->seat_number}";
	}
	
	public function isAvailableForEvent(int $eventId): bool
	{
		return $this->events()
			->wherePivot('event_id', $eventId)
			->wherePivot('status', 'available')
			->exists();
	}
}
