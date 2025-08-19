<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\EventType;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
	use SoftDeletes;
	
	protected $fillable = [
		'name',
		'description',
		'type',
		'max_capacity',
		'available_seats',
		'event_date',
		'venue',
		'price',
		'status'
	];
	
	protected $casts = [
		'event_date' => 'datetime',
		'price' => 'decimal:2',
		'type' => EventType::class
	];
	
	public function seats(): BelongsToMany
	{
		return $this->belongsToMany(Seat::class, 'event_seats')
			->withPivot('status')
			->withTimestamps();
	}
	
	public function reservations(): HasMany
	{
		return $this->hasMany(Reservation::class);
	}
	
	public function availableSeats(): BelongsToMany
	{
		return $this->belongsToMany(Seat::class, 'event_seats')
			->wherePivot('status', 'available');
	}
	
	public function isFullyBooked(): bool
	{
		return $this->available_seats <= 0;
	}
	
	public function decreaseAvailableSeats(): void
	{
		$this->decrement('available_seats');
	}
	
	public function increaseAvailableSeats(): void
	{
		$this->increment('available_seats');
	}
}
