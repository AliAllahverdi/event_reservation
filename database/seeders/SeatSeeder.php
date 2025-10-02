<?php

namespace Database\Seeders;

use App\Models\Seat;
use Illuminate\Database\Seeder;

class SeatSeeder extends Seeder
{
	public function run(): void
	{
		if (! Seat::query()->count()) {
			$seats = [];
			
			$sections = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J']; // 10 fərqli section
			
			foreach ($sections as $section) {
				for ($seat = 1; $seat <= 20; $seat++) {
					$seats[] = [
						'seat_number' => str_pad($seat, 2, '0', STR_PAD_LEFT),
						'section' => $section,
						'created_at' => now(),
						'updated_at' => now(),
					];
				}
			}
			
			Seat::insert($seats);
		}
	}
}
