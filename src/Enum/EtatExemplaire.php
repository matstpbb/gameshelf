<?php

namespace App\Enum;

enum EtatExemplaire: string
{
    case Neuf = 'neuf';
    case TresBon = 'tres_bon';
    case Bon = 'bon';
    case Correct = 'correct';

    public function getLabel(): string
    {
        return match ($this) {
            self::Neuf => 'Neuf',
            self::TresBon => 'Très bon',
            self::Bon => 'Bon',
            self::Correct => 'Correct',
        };
    }
}
