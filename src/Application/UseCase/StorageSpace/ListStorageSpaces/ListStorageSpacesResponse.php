<?php

declare(strict_types=1);

namespace App\Application\UseCase\StorageSpace\ListStorageSpaces;

use App\Application\ReadModel\StorageSpace\InfosStorageSpace;

final readonly class ListStorageSpacesResponse
{
    /**
     * @param list<InfosStorageSpace> $readModels
     */
    public function __construct(
        public array $readModels,
    ) {}
}
