<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\UseCase\Holder;

use App\Application\Port\Event\DomainEventPublisher;
use App\Application\Port\Service\GeneratorInterface;
use App\Application\UseCase\Holder\CreateHolder\CreateHolderRequest;
use App\Application\UseCase\Holder\CreateHolder\CreateHolderUseCase;
use App\Domain\Entity\Holder;
use App\Domain\Event\Holder\HolderCreated;
use App\Domain\Exception\AlreadyExistException;
use App\Domain\Exception\Holder\HolderAlreadyExistsException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Repository\HolderRepositoryInterface;
use App\Domain\ValueObject\Document\Email;
use App\Domain\ValueObject\Holder\HolderName;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Domain\ValueObject\Shared\Identifier\HolderId;
use PHPUnit\Framework\TestCase;

final class CreateHolderUseCaseTest extends TestCase
{
    private const ID = '01a17b0e-e559-7fc6-b4e1-4b96eaa3262c';

    public function testExecuteCreatesAHolderAndReturnsItsIdentifier(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->method('findByEmail')->willReturn(null);
        $holders->expects(self::once())->method('add');

        $response = $this->useCase($holders)->execute($this->request());

        self::assertSame(self::ID, $response->readModel->id->value());
    }

    public function testExecutePublishesAHolderCreatedEvent(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->method('findByEmail')->willReturn(null);
        $holders->expects(self::once())->method('add');

        $publisher = $this->createMock(DomainEventPublisher::class);
        $publisher->expects(self::once())->method('publish')
            ->with(self::callback(static fn (HolderCreated $event): bool => self::ID === $event->holderId()->value()
                && 'jane@example.com' === $event->email()->value));

        $this->useCase($holders, $publisher)->execute($this->request());
    }

    public function testExecuteRejectsADuplicateEmail(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->method('findByEmail')->willReturn(Holder::create(
            HolderId::make(self::ID),
            HolderName::make('Jane Doe'),
            BirthDate::make('1990-01-01'),
            Email::make('jane@example.com'),
        ));
        $holders->expects(self::never())->method('add');
        $publisher = $this->createMock(DomainEventPublisher::class);
        $publisher->expects(self::never())->method('publish');

        $this->expectException(HolderAlreadyExistsException::class);

        $this->useCase($holders, $publisher)->execute($this->request());
    }

    public function testADuplicateEmailBelongsToTheAlreadyExistCategory(): void
    {
        self::assertInstanceOf(AlreadyExistException::class, new HolderAlreadyExistsException());
    }

    private function useCase(
        HolderRepositoryInterface $holders,
        ?DomainEventPublisher $publisher = null,
    ): CreateHolderUseCase {
        $generator = $this->createStub(GeneratorInterface::class);
        $generator->method('generate')->willReturn(self::ID);

        return new CreateHolderUseCase(
            $generator,
            $holders,
            $publisher ?? $this->createStub(DomainEventPublisher::class),
        );
    }

    private function request(): CreateHolderRequest
    {
        return new CreateHolderRequest(
            holderName: 'Jane Doe',
            birthDate: '1990-01-01',
            email: 'jane@example.com',
        );
    }

    public function testExecuteLooksTheHolderUpByItsEmailValueObject(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->expects(self::once())->method('findByEmail')
            ->with(self::callback(static fn (Email $email): bool => 'jane@example.com' === $email->value))
            ->willReturn(null);

        $this->useCase($holders)->execute($this->request());
    }

    public function testExecuteRejectsAnImpossibleBirthDate(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->expects(self::never())->method('add');
        $publisher = $this->createMock(DomainEventPublisher::class);
        $publisher->expects(self::never())->method('publish');

        $this->expectException(InvalidValueException::class);

        $this->useCase($holders, $publisher)->execute(new CreateHolderRequest(
            holderName: 'Jane Doe',
            birthDate: '1990-02-30',
            email: 'jane@example.com',
        ));
    }
}
