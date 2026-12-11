<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\UseCase\StorageSpace;

use App\Application\Port\Event\DomainEventPublisher;
use App\Application\Port\Service\GeneratorInterface;
use App\Application\UseCase\StorageSpace\CreateStorageSpace\CreateStorageSpaceRequest;
use App\Application\UseCase\StorageSpace\CreateStorageSpace\CreateStorageSpaceUseCase;
use App\Domain\Entity\StorageSpace;
use App\Domain\Event\StorageSpace\StorageSpaceCreated;
use App\Domain\Exception\StorageSpace\StorageSpaceCodeAlreadyExistsException;
use App\Domain\Port\Repository\StorageSpaceRepositoryInterface;
use App\Domain\ValueObject\Shared\Identifier\StorageSpaceId;
use App\Domain\ValueObject\StorageSpace\StorageSpaceCode;
use App\Domain\ValueObject\StorageSpace\StorageSpaceDescription;
use App\Domain\ValueObject\StorageSpace\StorageSpaceName;
use App\Domain\ValueObject\StorageSpace\StorageSpaceStatus;
use PHPUnit\Framework\TestCase;

final class CreateStorageSpaceUseCaseTest extends TestCase
{
    public function testExecuteCreatesAnActiveStorageSpace(): void
    {
        $storageSpaces = $this->createMock(StorageSpaceRepositoryInterface::class);
        $storageSpaces->method('findByCode')->willReturn(null);
        $storageSpaces->expects(self::once())->method('add');

        $idGenerator = $this->createStub(GeneratorInterface::class);
        $idGenerator->method('generate')->willReturn('660e8400-e29b-41d4-a716-446655440000');

        $publisher = $this->createMock(DomainEventPublisher::class);
        $publisher->expects(self::once())
            ->method('publish')
            ->with(self::callback(
                static fn (object $event): bool => $event instanceof StorageSpaceCreated
                    && '660e8400-e29b-41d4-a716-446655440000' === $event->storageSpaceId()->value()
                    && 'EU-WEST-1' === $event->code()->value(),
            ));

        $useCase = new CreateStorageSpaceUseCase(
            storageSpaces: $storageSpaces,
            idGenerator: $idGenerator,
            domainEventPublisher: $publisher,
        );

        $readModel = $useCase->execute(new CreateStorageSpaceRequest(
            code: 'EU-WEST-1',
            name: 'EU West Primary',
            description: 'Primary storage space',
        ))->readModel;

        self::assertSame('660e8400-e29b-41d4-a716-446655440000', $readModel->id);
        self::assertSame('EU-WEST-1', $readModel->code);
        self::assertSame('EU West Primary', $readModel->name);
        self::assertSame(StorageSpaceStatus::Active->value, $readModel->status);
    }

    public function testExecuteRejectsADuplicateCode(): void
    {
        $existing = StorageSpace::create(
            id: StorageSpaceId::make('660e8400-e29b-41d4-a716-446655440000'),
            code: StorageSpaceCode::make('EU-WEST-1'),
            name: StorageSpaceName::make('EU West Primary'),
            description: StorageSpaceDescription::make('Primary storage space'),
        );

        $storageSpaces = $this->createMock(StorageSpaceRepositoryInterface::class);
        $storageSpaces->method('findByCode')->willReturn($existing);
        $storageSpaces->expects(self::never())->method('add');

        $idGenerator = $this->createStub(GeneratorInterface::class);

        $publisher = $this->createMock(DomainEventPublisher::class);
        $publisher->expects(self::never())->method('publish');

        $useCase = new CreateStorageSpaceUseCase(
            storageSpaces: $storageSpaces,
            idGenerator: $idGenerator,
            domainEventPublisher: $publisher,
        );

        $this->expectException(StorageSpaceCodeAlreadyExistsException::class);

        $useCase->execute(new CreateStorageSpaceRequest(
            code: 'EU-WEST-1',
            name: 'Another name',
            description: 'Primary storage space',
        ));
    }
}
