<?php

namespace App\Exceptions;

use Exception;

class ReservationException extends Exception
{
	public function __construct(string $message = "Rezervasiya xətası baş verdi", int $code = 400, Exception $previous = null)
	{
		parent::__construct($message, $code, $previous);
	}
}
