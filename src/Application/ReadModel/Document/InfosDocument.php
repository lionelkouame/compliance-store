<?php

declare(strict_types=1);

namespace App\Application\ReadModel\Document;

use App\Domain\Entity\Document;

/**
 * Projection en lecture seule d'un document, en types primitifs : la
 * présentation ne dépend pas des value objects du domaine.
 */
final readonly class InfosDocument
{
    public function __construct(
        public string $id,
        public string $holderId,
        public string $fileHash,
        public \DateTimeImmutable $createdAt,
    ) {}

    public static function fromEntity(Document $document): self
    {
        return new self(
            id: $document->id()->value(),
            holderId: $document->holderId()->value(),
            fileHash: $document->fileHash()->value(),
            createdAt: $document->createdAt(),
        );
    }
}
