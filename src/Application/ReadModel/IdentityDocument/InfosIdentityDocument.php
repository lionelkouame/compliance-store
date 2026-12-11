<?php

declare(strict_types=1);

namespace App\Application\ReadModel\IdentityDocument;

use App\Domain\Entity\IdentityDocument;

/**
 * Projection en lecture seule d'une pièce d'identité, en types primitifs.
 *
 * La date d'expiration est au format Y-m-d.
 */
final readonly class InfosIdentityDocument
{
    public function __construct(
        public string $id,
        public string $type,
        public string $country,
        public string $number,
        public string $expiresAt,
        public \DateTimeImmutable $createdAt,
    ) {}

    public static function fromEntity(IdentityDocument $identityDocument): self
    {
        return new self(
            id: $identityDocument->id()->value(),
            type: $identityDocument->type()->value,
            country: $identityDocument->country()->value(),
            number: $identityDocument->number()->value(),
            expiresAt: (string) $identityDocument->expiresAt(),
            createdAt: $identityDocument->createdAt(),
        );
    }
}
