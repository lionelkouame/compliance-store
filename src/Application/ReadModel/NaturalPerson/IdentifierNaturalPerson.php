<?php

declare(strict_types=1);

namespace App\Application\ReadModel\NaturalPerson;

/**
 * Résultat de la création d'une personne physique : son identifiant.
 */
final readonly class IdentifierNaturalPerson
{
    public function __construct(
        public string $id,
    ) {}
}
