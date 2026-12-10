<?php

declare(strict_types=1);

namespace App\Application\ReadModel\Holder;

use App\Domain\Entity\Holder;

/**
 * Projection en lecture seule d'un titulaire, en types primitifs.
 *
 * Les dates calendaires (date de naissance) sont au format Y-m-d.
 */
final readonly class InfosHolder
{
    public function __construct(
        public string $id,
        public string $naturalPersonId,
        public string $name,
        public string $birthDate,
        public string $status,
        public string $email,
        public \DateTimeImmutable $createdAt,
        public ?\DateTimeImmutable $consentCollectedAt,
        public ?\DateTimeImmutable $erasureRequestedAt,
        public ?\DateTimeImmutable $anonymizedAt,
    ) {}

    public static function fromEntity(Holder $holder): self
    {
        return new self(
            id: $holder->id()->value(),
            naturalPersonId: $holder->naturalPersonId()->value(),
            name: $holder->name()->value(),
            birthDate: (string) $holder->birthDate(),
            status: $holder->status()->value,
            email: $holder->email()->value(),
            createdAt: $holder->createdAt(),
            consentCollectedAt: $holder->consentCollectedAt(),
            erasureRequestedAt: $holder->erasureRequestedAt(),
            anonymizedAt: $holder->anonymizedAt(),
        );
    }
}
