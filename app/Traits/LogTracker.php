<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait LogTracker
{
	protected function logActivity(string $action, array $data = []): void
	{
		Log::info("Model Activity: {$action}", [
			'model' => static::class,
			'model_id' => $this->id ?? null,
			'action' => $action,
			'data' => $data,
			'timestamp' => now(),
			'user_id' => auth()->id()
		]);
	}
	
	protected static function bootLogsActivity(): void
	{
		static::created(function ($model) {
			$model->logActivity('created', $model->toArray());
		});
		
		static::updated(function ($model) {
			$model->logActivity('updated', [
				'changes' => $model->getChanges(),
				'original' => $model->getOriginal()
			]);
		});
		
		static::deleted(function ($model) {
			$model->logActivity('deleted', $model->toArray());
		});
	}
}
