<?php

namespace App\Traits;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

trait WebResponder
{
	protected function successRedirect(string $route, string $message = 'Əməliyyat uğurla tamamlandı', array $parameters = []): RedirectResponse
	{
		return redirect()->route($route, $parameters)->with('success', $message);
	}
	
	protected function errorRedirect(string $route, string $message = 'Xəta baş verdi', array $parameters = []): RedirectResponse
	{
		return redirect()->route($route, $parameters)->with('error', $message);
	}
	
	protected function backWithSuccess(string $message = 'Əməliyyat uğurla tamamlandı'): RedirectResponse
	{
		return redirect()->back()->with('success', $message);
	}
	
	protected function backWithError(string $message = 'Xəta baş verdi'): RedirectResponse
	{
		return redirect()->back()->with('error', $message);
	}
	
	protected function backWithInput(string $message = 'Məlumatları yenidən yoxlayın'): RedirectResponse
	{
		return redirect()->back()->withInput()->with('error', $message);
	}
	
	protected function backWithValidationError(\Exception $e): RedirectResponse
	{
		return redirect()->back()
			->withInput()
			->with('error', 'Forma məlumatlarında xəta var: ' . $e->getMessage());
	}
	
	protected function successView(string $view, array $data = [], string $message = 'Əməliyyat uğurlu'): View
	{
		$data['success_message'] = $message;
		return view($view, $data);
	}
	
	protected function errorView(string $view, array $data = [], string $message = 'Xəta baş verdi'): View
	{
		$data['error_message'] = $message;
		return view($view, $data);
	}
	
	protected function notFoundRedirect(string $route = 'admin.events.index', string $message = 'Axtarılan məlumat tapılmadı'): RedirectResponse
	{
		return redirect()->route($route)->with('error', $message);
	}
	
	protected function unauthorizedRedirect(string $route = 'admin.events.index', string $message = 'Bu əməliyyat üçün icazəniz yoxdur'): RedirectResponse
	{
		return redirect()->route($route)->with('error', $message);
	}
	
	protected function redirectWithMessage(string $route, string $type, string $message, array $parameters = []): RedirectResponse
	{
		return redirect()->route($route, $parameters)->with($type, $message);
	}
	
	protected function successWithData(string $route, array $data = [], string $message = 'Uğurlu', array $parameters = []): RedirectResponse
	{
		return redirect()->route($route, $parameters)
			->with('success', $message)
			->with('data', $data);
	}
	
	protected function handleException(\Exception $e, string $fallbackRoute = 'admin.events.index', string $customMessage = null): RedirectResponse
	{
		$message = $customMessage ?? 'Sistem xətası baş verdi: ' . $e->getMessage();
		
		Log::error('Controller Exception: ' . $e->getMessage(), [
			'file' => $e->getFile(),
			'line' => $e->getLine(),
			'trace' => $e->getTraceAsString()
		]);
		
		return redirect()->route($fallbackRoute)->with('error', $message);
	}
	
	protected function confirmationRedirect(string $route, string $message, array $parameters = []): RedirectResponse
	{
		return redirect()->route($route, $parameters)->with('warning', $message);
	}
	
	protected function infoRedirect(string $route, string $message, array $parameters = []): RedirectResponse
	{
		return redirect()->route($route, $parameters)->with('info', $message);
	}
	
	protected function flashAndRedirect(string $route, array $flashData, array $parameters = []): RedirectResponse
	{
		$redirect = redirect()->route($route, $parameters);
		
		foreach ($flashData as $key => $value) {
			$redirect->with($key, $value);
		}
		
		return $redirect;
	}
	
	protected function conditionalRedirect(bool $condition, string $successRoute, string $errorRoute, string $successMessage = 'Uğurlu', string $errorMessage = 'Xəta'): RedirectResponse
	{
		if ($condition) {
			return $this->successRedirect($successRoute, $successMessage);
		}
		
		return $this->errorRedirect($errorRoute, $errorMessage);
	}
	
	protected function bulkActionResponse(int $successCount, int $totalCount, string $action, string $route): RedirectResponse
	{
		if ($successCount === 0) {
			return $this->errorRedirect($route, "Heç bir element {$action} edilə bilmədi");
		}
		
		if ($successCount === $totalCount) {
			return $this->successRedirect($route, "{$totalCount} element uğurla {$action} edildi");
		}
		
		return $this->redirectWithMessage(
			$route,
			'warning',
			"{$successCount}/{$totalCount} element {$action} edildi. Bəziləri uğursuz oldu."
		);
	}
	
	protected function createSuccessResponse(string $entityName, string $showRoute, $entityId): RedirectResponse
	{
		return $this->successRedirect(
			$showRoute,
			"{$entityName} uğurla yaradıldı!",
			['id' => $entityId]
		);
	}
	
	protected function updateSuccessResponse(string $entityName, string $showRoute, $entityId): RedirectResponse
	{
		return $this->successRedirect(
			$showRoute,
			"{$entityName} uğurla yeniləndi!",
			['id' => $entityId]
		);
	}
	
	protected function deleteSuccessResponse(string $entityName, string $indexRoute): RedirectResponse
	{
		return $this->successRedirect(
			$indexRoute,
			"{$entityName} uğurla silindi!"
		);
	}
	
	protected function restoreSuccessResponse(string $entityName, string $indexRoute): RedirectResponse
	{
		return $this->successRedirect(
			$indexRoute,
			"{$entityName} uğurla bərpa edildi!"
		);
	}
	
	protected function cancelSuccessResponse(string $entityName, string $indexRoute): RedirectResponse
	{
		return $this->successRedirect(
			$indexRoute,
			"{$entityName} uğurla ləğv edildi!"
		);
	}
	
	protected function validationFailedResponse(string $message = 'Forma məlumatlarında xətalar var'): RedirectResponse
	{
		return $this->backWithInput($message);
	}
	
	protected function permissionDeniedResponse(string $route = 'admin.events.index'): RedirectResponse
	{
		return $this->errorRedirect(
			$route,
			'Bu əməliyyat üçün yetərli icazəniz yoxdur'
		);
	}
	
	protected function resourceNotFoundResponse(string $entityName, string $route = 'admin.events.index'): RedirectResponse
	{
		return $this->errorRedirect(
			$route,
			"{$entityName} tapılmadı və ya silinmiş ola bilər"
		);
	}
}