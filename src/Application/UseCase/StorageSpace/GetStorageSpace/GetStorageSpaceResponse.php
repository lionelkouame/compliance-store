<?php

declare(strict_types=1);

namespace App\Application\UseCase\StorageSpace\GetStorageSpace;

use App\Application\ReadModel\StorageSpace\InfosStorageSpace;

final readonly class GetStorageSpaceResponse
{
    public function __construct(
        public InfosStorageSpace $readModel,
    ) {}
}
