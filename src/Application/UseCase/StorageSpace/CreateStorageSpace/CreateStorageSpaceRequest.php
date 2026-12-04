<?php

declare(strict_types=1);

namespace App\Application\UseCase\StorageSpace\CreateStorageSpace;


final readonly class CreateStorageSpaceRequest
{
    public function __construct(
        public string $code,
        public string $name,
        public string $description,
    ) {}
}
