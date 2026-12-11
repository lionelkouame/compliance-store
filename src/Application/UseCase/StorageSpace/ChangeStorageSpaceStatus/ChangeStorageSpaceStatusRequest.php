<?php

declare(strict_types=1);

namespace App\Application\UseCase\StorageSpace\ChangeStorageSpaceStatus;


final readonly class ChangeStorageSpaceStatusRequest
{
    public function __construct(
        public string $id,
        public string $status,
    ) {}
}
