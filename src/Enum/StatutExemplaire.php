<?php

namespace App\Enum;

enum StatutExemplaire: string
{
    case EnVente = 'en_vente';
    case Reserve = 'reserve';
    case Vendu = 'vendu';

    public function getLabel(): string
    {
        return match ($this) {
            self::EnVente => 'En vente',
            self::Reserve => 'Réservé',
            self::Vendu => 'Vendu',
        };
    }
}
