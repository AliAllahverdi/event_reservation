<?php

namespace Database\Seeders;

use App\Models\Seat;
use Illuminate\Database\Seeder;

class SeatSeeder extends Seeder
{
	public function run(): void {
		if (! Seat::query()->count()) {
			$seats = [];
			
			for ($section = 1; $section <= 10; $section++) {
				for ($seat = 1; $seat <= 20; $seat++) {
					$seats[] = [
						'seat_number' => str_pad($seat, 2, '0', STR_PAD_LEFT),
						'section' => $section <= 5 ? 'A':'B',
						'seat_type' => $section <= 2 ? 'vip':'regular',
						'created_at' => now(),
						'updated_at' => now(),
					];
				}
			}
			
			Seat::insert($seats);
		}
	}
}
