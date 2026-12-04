<?php

declare(strict_types=1);

namespace App\Application\UseCase\StorageSpace\CreateStorageSpace;

use App\Application\ReadModel\StorageSpace\InfosStorageSpace;

final readonly class CreateStorageSpaceResponse
{
    public function __construct(
        public InfosStorageSpace $readModel,
    ) {}
}
