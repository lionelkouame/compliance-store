<?php

declare(strict_types=1);

namespace App\Application\UseCase\StorageSpace\ChangeStorageSpaceStatus;

use App\Application\ReadModel\StorageSpace\InfosStorageSpace;

final readonly class ChangeStorageSpaceStatusResponse
{
    public function __construct(
        public InfosStorageSpace $readModel,
    ) {}
}
