<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\StorageSpace;

use App\Application\ReadModel\StorageSpace\InfosStorageSpace;

/**
 * Shared by every StorageSpace operation: they all expose the same representation.
 */
final readonly class StorageSpaceOutput
{
    public function __construct(
        public string $id,
        public string $code,
        public string $name,
        public string $description,
        public string $status,
        public string $createdAt,
    ) {}

    public static function fromReadModel(InfosStorageSpace $readModel): self
    {
        return new self(
            id: $readModel->id,
            code: $readModel->code,
            name: $readModel->name,
            description: $readModel->description,
            status: $readModel->status,
            createdAt: $readModel->createdAt->format(\DateTimeInterface::ATOM),
        );
    }
}
