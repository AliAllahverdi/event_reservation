<?php

namespace App\Providers;

use App\Interfaces\EventServiceInterface;
use App\Interfaces\ReservationServiceInterface;
use App\Interfaces\SeatServiceInterface;
use App\Services\EventService;
use App\Services\ReservationService;
use App\Services\SeatService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
	public function register(): void
	{
		$this->app->bind(EventServiceInterface::class, EventService::class);
		$this->app->bind(SeatServiceInterface::class, SeatService::class);
		$this->app->bind(ReservationServiceInterface::class, ReservationService::class);
	}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
