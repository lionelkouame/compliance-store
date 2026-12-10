<?php

declare(strict_types=1);

namespace App\Application\ReadModel\StorageSpace;

use App\Domain\Entity\StorageSpace;

/**
 * Projection en lecture seule d'un espace de stockage, en types primitifs,
 * partagée par tous les use cases StorageSpace.
 */
final readonly class InfosStorageSpace
{
    public function __construct(
        public string $id,
        public string $code,
        public string $name,
        public string $description,
        public string $status,
        public \DateTimeImmutable $createdAt,
    ) {}

    public static function fromEntity(StorageSpace $storageSpace): self
    {
        return new self(
            id: $storageSpace->id()->value(),
            code: $storageSpace->code()->value(),
            name: $storageSpace->name()->value(),
            description: $storageSpace->description()->value(),
            status: $storageSpace->status()->value,
            createdAt: $storageSpace->createdAt(),
        );
    }
}
