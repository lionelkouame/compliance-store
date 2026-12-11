<?php

declare(strict_types=1);

namespace App\Application\UseCase\StorageSpace\GetStorageSpace;


final readonly class GetStorageSpaceRequest
{
    public function __construct(
        public string $id,
    ) {}
}
