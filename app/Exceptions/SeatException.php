<?php

namespace App\Exceptions;

use Exception;

class SeatException extends Exception
{
	public function __construct(string $message = "Oturacaq xətası baş verdi", int $code = 404, Exception $previous = null)
	{
		parent::__construct($message, $code, $previous);
	}
}
