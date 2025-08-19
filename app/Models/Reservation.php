<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model
{
	use HasFactory;
	
	protected $fillable = [
		'event_id',
		'seat_id',
		'first_name',
		'last_name',
		'phone',
		'id_number',
		'status',
		'reserved_at'
	];
	
	protected $casts = [
		'reserved_at' => 'datetime'
	];
	
	public function event(): BelongsTo
	{
		return $this->belongsTo(Event::class);
	}
	
	public function seat(): BelongsTo
	{
		return $this->belongsTo(Seat::class);
	}
	
	public function getFullNameAttribute(): string
	{
		return "{$this->first_name} {$this->last_name}";
	}
	
	public function cancel(): void
	{
		$this->update(['status' => 'cancelled']);
		$this->event->increaseAvailableSeats();
		
		$this->event->seats()
			->wherePivot('seat_id', $this->seat_id)
			->updateExistingPivot($this->seat_id, ['status' => 'available']);
	}
}
