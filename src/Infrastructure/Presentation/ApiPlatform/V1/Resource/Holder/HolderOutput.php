<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Holder;

use App\Application\ReadModel\Holder\InfosHolder;

/**
 * Représentation d'un titulaire, partagée par la lecture par identifiant et
 * par la recherche par email.
 */
final readonly class HolderOutput
{
    public function __construct(
        public string $holderId,
        public string $naturalPersonId,
        public string $holderName,
        public string $birthDate,
        public string $status,
        public string $email,
        public string $createdAt,
        public ?string $consentCollectedAt,
        public ?string $erasureRequestedAt,
        public ?string $anonymizedAt,
    ) {}

    public static function fromReadModel(InfosHolder $readModel): self
    {
        return new self(
            holderId: $readModel->id,
            naturalPersonId: $readModel->naturalPersonId,
            holderName: $readModel->name,
            birthDate: $readModel->birthDate,
            status: $readModel->status,
            email: $readModel->email,
            createdAt: $readModel->createdAt->format(\DateTimeInterface::ATOM),
            consentCollectedAt: $readModel->consentCollectedAt?->format(\DateTimeInterface::ATOM),
            erasureRequestedAt: $readModel->erasureRequestedAt?->format(\DateTimeInterface::ATOM),
            anonymizedAt: $readModel->anonymizedAt?->format(\DateTimeInterface::ATOM),
        );
    }
}
