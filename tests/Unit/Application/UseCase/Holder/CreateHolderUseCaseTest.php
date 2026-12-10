<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\UseCase\Holder;

use App\Application\Port\Event\DomainEventPublisher;
use App\Application\Port\Service\GeneratorInterface;
use App\Application\UseCase\Holder\CreateHolder\CreateHolderRequest;
use App\Application\UseCase\Holder\CreateHolder\CreateHolderUseCase;
use App\Domain\Entity\Holder;
use App\Domain\Entity\NaturalPerson;
use App\Domain\Event\Holder\HolderCreated;
use App\Domain\Exception\AlreadyExistException;
use App\Domain\Exception\Holder\HolderAlreadyExistsException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\NaturalPerson\NaturalPersonNotFoundException;
use App\Domain\Port\Repository\HolderRepositoryInterface;
use App\Domain\Port\Repository\NaturalPersonRepositoryInterface;
use App\Domain\ValueObject\Document\Email;
use App\Domain\ValueObject\Holder\HolderName;
use App\Domain\ValueObject\NaturalPerson\FirstName;
use App\Domain\ValueObject\NaturalPerson\Gender;
use App\Domain\ValueObject\NaturalPerson\LastName;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Domain\ValueObject\Shared\Identifier\HolderId;
use App\Domain\ValueObject\Shared\Identifier\NaturalPersonId;
use PHPUnit\Framework\TestCase;

final class CreateHolderUseCaseTest extends TestCase
{
    private const ID = '01a17b0e-e559-7fc6-b4e1-4b96eaa3262c';
    private const NATURAL_PERSON_ID = '0192f0c1-0000-7000-8000-0000000000aa';

    public function testExecuteCreatesAHolderAndReturnsItsIdentifier(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->method('findByEmail')->willReturn(null);
        $holders->expects(self::once())->method('add');

        $response = $this->useCase($holders)->execute($this->request());

        self::assertSame(self::ID, $response->readModel->id);
    }

    public function testExecutePublishesAHolderCreatedEvent(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->method('findByEmail')->willReturn(null);
        $holders->expects(self::once())->method('add');

        $publisher = $this->createMock(DomainEventPublisher::class);
        $publisher->expects(self::once())->method('publish')
            ->with(self::callback(static fn (HolderCreated $event): bool => self::ID === $event->holderId()->value()
                && 'jane@example.com' === $event->email()->value()));

        $this->useCase($holders, $publisher)->execute($this->request());
    }

    public function testExecuteRejectsADuplicateEmail(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->method('findByEmail')->willReturn(Holder::create(
            HolderId::make(self::ID),
            NaturalPersonId::make(self::NATURAL_PERSON_ID),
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

    public function testExecuteRejectsAnUnknownNaturalPerson(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->method('findByEmail')->willReturn(null);
        $holders->expects(self::never())->method('add');

        $this->expectException(NaturalPersonNotFoundException::class);

        $this->useCase($holders, naturalPersonExists: false)->execute($this->request());
    }

    public function testExecuteRejectsANaturalPersonThatAlreadyHasAHolder(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->method('findByEmail')->willReturn(null);
        $holders->method('findByNaturalPersonId')->willReturn(Holder::create(
            HolderId::make(self::ID),
            NaturalPersonId::make(self::NATURAL_PERSON_ID),
            HolderName::make('Jane Doe'),
            BirthDate::make('1990-01-01'),
            Email::make('other@example.com'),
        ));
        $holders->expects(self::never())->method('add');

        $this->expectException(HolderAlreadyExistsException::class);
        $this->expectExceptionMessage('natural person');

        $this->useCase($holders)->execute($this->request());
    }

    private function useCase(
        HolderRepositoryInterface $holders,
        ?DomainEventPublisher $publisher = null,
        bool $naturalPersonExists = true,
    ): CreateHolderUseCase {
        $generator = $this->createStub(GeneratorInterface::class);
        $generator->method('generate')->willReturn(self::ID);

        $naturalPersons = $this->createStub(NaturalPersonRepositoryInterface::class);
        $naturalPersons->method('findById')->willReturn($naturalPersonExists ? NaturalPerson::create(
            NaturalPersonId::make(self::NATURAL_PERSON_ID),
            Gender::Female,
            FirstName::make('Jane'),
            LastName::make('Doe'),
            BirthDate::make('1990-01-01'),
        ) : null);

        return new CreateHolderUseCase(
            $generator,
            $holders,
            $naturalPersons,
            $publisher ?? $this->createStub(DomainEventPublisher::class),
        );
    }

    private function request(): CreateHolderRequest
    {
        return new CreateHolderRequest(
            holderName: 'Jane Doe',
            naturalPersonId: self::NATURAL_PERSON_ID,
            birthDate: '1990-01-01',
            email: 'jane@example.com',
        );
    }

    public function testExecuteLooksTheHolderUpByItsEmailValueObject(): void
    {
        $holders = $this->createMock(HolderRepositoryInterface::class);
        $holders->expects(self::once())->method('findByEmail')
            ->with(self::callback(static fn (Email $email): bool => 'jane@example.com' === $email->value()))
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
            naturalPersonId: self::NATURAL_PERSON_ID,
            birthDate: '1990-02-30',
            email: 'jane@example.com',
        ));
    }
}
