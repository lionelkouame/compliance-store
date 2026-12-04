<?php

declare(strict_types=1);

namespace App\Application\UseCase\StorageSpace\ListStorageSpaces;

use App\Domain\Entity\StorageSpace;
use App\Domain\Port\Repository\StorageSpaceRepositoryInterface;
use App\Application\ReadModel\StorageSpace\InfosStorageSpace;

final readonly class ListStorageSpacesUseCase
{
    public function __construct(
        private StorageSpaceRepositoryInterface $storageSpaces,
    ) {}

    public function execute(ListStorageSpacesRequest $request): ListStorageSpacesResponse
    {
        return new ListStorageSpacesResponse(array_map(
            static fn (StorageSpace $storageSpace): InfosStorageSpace => InfosStorageSpace::fromEntity($storageSpace),
            $this->storageSpaces->findAll(),
        ));
    }
}
