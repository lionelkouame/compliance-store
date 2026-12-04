<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\StoreDocument;

use App\Application\ReadModel\Document\InfosDocument;

final readonly class StoreDocumentResponse
{
    public function __construct(
        public InfosDocument $readModel,
    ) {}
}
