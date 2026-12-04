<?php

declare(strict_types=1);

namespace App\Application\UseCase\StorageSpace\CreateStorageSpace;

use App\Application\Port\Event\DomainEventPublisher;
use App\Application\Port\Service\GeneratorInterface;
use App\Domain\Entity\StorageSpace;
use App\Domain\Event\StorageSpace\StorageSpaceCreated;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\StorageSpace\StorageSpaceCodeAlreadyExistsException;
use App\Domain\Port\Repository\StorageSpaceRepositoryInterface;
use App\Application\ReadModel\StorageSpace\InfosStorageSpace;
use App\Domain\ValueObject\Shared\Identifier\StorageSpaceId;
use App\Domain\ValueObject\StorageSpace\StorageSpaceCode;
use App\Domain\ValueObject\StorageSpace\StorageSpaceDescription;
use App\Domain\ValueObject\StorageSpace\StorageSpaceName;

final readonly class CreateStorageSpaceUseCase
{
    public function __construct(
        private StorageSpaceRepositoryInterface $storageSpaces,
        private GeneratorInterface $idGenerator,
        private DomainEventPublisher $domainEventPublisher,
    ) {}

    /**
     * @throws StorageSpaceCodeAlreadyExistsException when the code is already taken
     * @throws InvalidValueException when the code or the name is invalid
     */
    public function execute(CreateStorageSpaceRequest $request): CreateStorageSpaceResponse
    {
        $code = new StorageSpaceCode($request->code);
        $name = new StorageSpaceName($request->name);
        $description = new StorageSpaceDescription($request->description);

        if (null !== $this->storageSpaces->findByCode($code)) {
            throw StorageSpaceCodeAlreadyExistsException::withCode($code);
        }

        $storageSpace = StorageSpace::create(
            id: StorageSpaceId::fromString($this->idGenerator->generate()),
            code: $code,
            name: $name,
            description: $description,
        );

        $this->storageSpaces->add($storageSpace);

        $this->domainEventPublisher->publish(
            StorageSpaceCreated::fromStorageSpace($storageSpace),
        );

        return new CreateStorageSpaceResponse(
            InfosStorageSpace::fromEntity($storageSpace),
        );
    }
}
