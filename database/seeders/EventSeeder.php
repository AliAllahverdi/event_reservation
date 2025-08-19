<?php

namespace Database\Seeders;

use App\Enums\EventType;
use App\Models\Event;
use App\Models\Seat;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
	public function run(): void
	{
		$events = [
			[
				'id' => 1,
				'name' => 'Klassik Musiqi Konserti',
				'description' => 'Azərbaycan Dövlət Filarmoniyası konserti',
				'type' => EventType::KONSERT->value,
				'max_capacity' => 50,
				'available_seats' => 50,
				'event_date' => now()->addDays(30),
				'venue' => 'Filarmoniya',
				'price' => 25.00,
				'status' => 'active'
			],
			[
				'id' => 2,
				'name' => 'Teatr Tamaşası - Koroğlu',
				'description' => 'Azərbaycan Dövlət Akademik Milli Dram Teatrı',
				'type' => EventType::TEATR->value,
				'max_capacity' => 30,
				'available_seats' => 30,
				'event_date' => now()->addDays(15),
				'venue' => 'Milli Teatr',
				'price' => 15.00,
				'status' => 'active'
			]
		];
		
		foreach ($events as $item) {
			$event = Event::updateOrCreate(['id' => $item['id']], $item);

			$seats = Seat::limit($item['max_capacity'])->get();

			$event->seats()->sync($seats);
		}
	}
}
