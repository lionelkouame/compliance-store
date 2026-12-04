<?php

declare(strict_types=1);

namespace App\Application\ReadModel\Holder;

/**
 * Résultat de la création d'un titulaire : son identifiant.
 */
final readonly class CreateHolderRead
{
    public function __construct(
        public string $id,
    ) {}
}
