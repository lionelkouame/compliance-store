<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\UseCase\StorageSpace;

use App\Application\UseCase\StorageSpace\ChangeStorageSpaceStatus\ChangeStorageSpaceStatusRequest;
use App\Application\UseCase\StorageSpace\ChangeStorageSpaceStatus\ChangeStorageSpaceStatusUseCase;
use App\Domain\Entity\StorageSpace;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\StorageSpace\InvalidStorageSpaceStatusTransitionException;
use App\Domain\Exception\StorageSpace\StorageSpaceNotFoundException;
use App\Domain\Port\Repository\StorageSpaceRepositoryInterface;
use App\Domain\Port\Service\IdValidatorInterface;
use App\Domain\ValueObject\Shared\Identifier\StorageSpaceId;
use App\Domain\ValueObject\StorageSpace\StorageSpaceCode;
use App\Domain\ValueObject\StorageSpace\StorageSpaceDescription;
use App\Domain\ValueObject\StorageSpace\StorageSpaceName;
use App\Domain\ValueObject\StorageSpace\StorageSpaceStatus;
use PHPUnit\Framework\TestCase;

final class ChangeStorageSpaceStatusUseCaseTest extends TestCase
{
    public function testExecuteTransitionsAnExistingStorageSpace(): void
    {
        $existing = StorageSpace::create(
            id: StorageSpaceId::make('660e8400-e29b-41d4-a716-446655440000'),
            code: StorageSpaceCode::make('EU-WEST-1'),
            name: StorageSpaceName::make('EU West Primary'),
            description: StorageSpaceDescription::make('Primary storage space'),
        );

        $storageSpaces = $this->createMock(StorageSpaceRepositoryInterface::class);
        $storageSpaces->method('getById')->willReturn($existing);
        $storageSpaces->expects(self::once())->method('update')
            ->with(self::callback(static fn (StorageSpace $s) => StorageSpaceStatus::Archived === $s->status()));

        $idValidator = $this->createStub(IdValidatorInterface::class);
        $idValidator->method('isValid')->willReturn(true);

        $useCase = new ChangeStorageSpaceStatusUseCase(
            storageSpaces: $storageSpaces,
            idValidator: $idValidator,
        );

        $response = $useCase->execute(new ChangeStorageSpaceStatusRequest(
            id: '660e8400-e29b-41d4-a716-446655440000',
            status: 'archived',
        ));

        self::assertSame(StorageSpaceStatus::Archived->value, $response->readModel->status);
        self::assertSame('EU-WEST-1', $response->readModel->code);
    }

    public function testExecuteThrowsWhenStorageSpaceDoesNotExist(): void
    {
        $storageSpaces = $this->createMock(StorageSpaceRepositoryInterface::class);
        $storageSpaces->method('getById')->willThrowException(new StorageSpaceNotFoundException());
        $storageSpaces->expects(self::never())->method('update');

        $idValidator = $this->createStub(IdValidatorInterface::class);
        $idValidator->method('isValid')->willReturn(true);

        $useCase = new ChangeStorageSpaceStatusUseCase(
            storageSpaces: $storageSpaces,
            idValidator: $idValidator,
        );

        $this->expectException(StorageSpaceNotFoundException::class);

        $useCase->execute(new ChangeStorageSpaceStatusRequest(
            id: '660e8400-e29b-41d4-a716-446655440000',
            status: 'archived',
        ));
    }

    public function testExecuteRejectsAnInvalidStatus(): void
    {
        $existing = StorageSpace::create(
            id: StorageSpaceId::make('660e8400-e29b-41d4-a716-446655440000'),
            code: StorageSpaceCode::make('EU-WEST-1'),
            name: StorageSpaceName::make('EU West Primary'),
            description: StorageSpaceDescription::make('Primary storage space'),
        );

        $storageSpaces = $this->createMock(StorageSpaceRepositoryInterface::class);
        $storageSpaces->method('getById')->willReturn($existing);
        $storageSpaces->expects(self::never())->method('update');

        $idValidator = $this->createStub(IdValidatorInterface::class);
        $idValidator->method('isValid')->willReturn(true);

        $useCase = new ChangeStorageSpaceStatusUseCase(
            storageSpaces: $storageSpaces,
            idValidator: $idValidator,
        );

        $this->expectException(InvalidValueException::class);

        $useCase->execute(new ChangeStorageSpaceStatusRequest(
            id: '660e8400-e29b-41d4-a716-446655440000',
            status: 'bogus',
        ));
    }

    public function testExecuteTreatsAMalformedIdAsNotFound(): void
    {
        $storageSpaces = $this->createMock(StorageSpaceRepositoryInterface::class);
        $storageSpaces->expects(self::never())->method('getById');
        $storageSpaces->expects(self::never())->method('update');

        $idValidator = $this->createStub(IdValidatorInterface::class);
        $idValidator->method('isValid')->willReturn(false);

        $useCase = new ChangeStorageSpaceStatusUseCase(
            storageSpaces: $storageSpaces,
            idValidator: $idValidator,
        );

        $this->expectException(StorageSpaceNotFoundException::class);

        $useCase->execute(new ChangeStorageSpaceStatusRequest(
            id: 'not-a-uuid',
            status: 'archived',
        ));
    }

    public function testExecuteRejectsATransitionForbiddenByTheLifecycle(): void
    {
        $archived = StorageSpace::create(
            id: StorageSpaceId::make('660e8400-e29b-41d4-a716-446655440000'),
            code: StorageSpaceCode::make('EU-WEST-1'),
            name: StorageSpaceName::make('EU West Primary'),
            description: StorageSpaceDescription::make('Primary storage space'),
        )->withStatus(StorageSpaceStatus::Archived);

        $storageSpaces = $this->createMock(StorageSpaceRepositoryInterface::class);
        $storageSpaces->method('getById')->willReturn($archived);
        $storageSpaces->expects(self::never())->method('update');

        $idValidator = $this->createStub(IdValidatorInterface::class);
        $idValidator->method('isValid')->willReturn(true);

        $this->expectException(InvalidStorageSpaceStatusTransitionException::class);

        (new ChangeStorageSpaceStatusUseCase(storageSpaces: $storageSpaces, idValidator: $idValidator))
            ->execute(new ChangeStorageSpaceStatusRequest(id: '660e8400-e29b-41d4-a716-446655440000', status: 'active'));
    }
}
