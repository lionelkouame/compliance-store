<?php

declare(strict_types=1);

namespace App\Application\ReadModel\NaturalPerson;

use App\Domain\Entity\NaturalPerson;

/**
 * Projection en lecture seule d'une personne physique, en types primitifs.
 *
 * La date de naissance est au format Y-m-d.
 */
final readonly class InfosNaturalPerson
{
    public function __construct(
        public string $id,
        public string $gender,
        public string $firstName,
        public string $lastName,
        public string $birthDate,
        public \DateTimeImmutable $createdAt,
    ) {}

    public static function fromEntity(NaturalPerson $naturalPerson): self
    {
        return new self(
            id: $naturalPerson->id()->value(),
            gender: $naturalPerson->gender()->value,
            firstName: $naturalPerson->firstName()->value(),
            lastName: $naturalPerson->lastName()->value(),
            birthDate: (string) $naturalPerson->birthDate(),
            createdAt: $naturalPerson->createdAt(),
        );
    }
}
