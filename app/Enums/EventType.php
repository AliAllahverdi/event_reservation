<?php

namespace App\Enums;

enum EventType: string
{
	case KONSERT = 'konsert';
	case TEATR = 'teatr';
	case KONFERENS = 'konferens';
	case SEMINAR = 'seminar';
	case XEYRIYYE = 'xeyriyyə';
	case DIGER = 'digər';
	
	public function label(): string
	{
		return match($this) {
			self::KONSERT => 'Konsert',
			self::TEATR => 'Teatr',
			self::KONFERENS => 'Konferens',
			self::SEMINAR => 'Seminar',
			self::XEYRIYYE => 'Xeyriyyə İşləri',
			self::DIGER => 'Digər',
		};
	}
	
	public static function options(): array
	{
		$options = [];
		foreach (self::cases() as $case) {
			$options[$case->value] = $case->label();
		}
		return $options;
	}
	
	public static function values(): array
	{
		return array_column(self::cases(), 'value');
	}
}