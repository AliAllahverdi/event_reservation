<?php

namespace App\Exceptions;

use Exception;

class EventException extends Exception
{
	public function __construct(string $message = "Event xətası baş verdi", int $code = 404, Exception $previous = null)
	{
		parent::__construct($message, $code, $previous);
	}
}
