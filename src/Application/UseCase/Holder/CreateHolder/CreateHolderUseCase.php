<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\CreateHolder;

use App\Application\Port\Event\DomainEventPublisher;
use App\Application\Port\Service\GeneratorInterface;
use App\Domain\Entity\Holder;
use App\Domain\Event\Holder\HolderCreated;
use App\Domain\Exception\Holder\HolderAlreadyExistsException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\NaturalPerson\NaturalPersonNotFoundException;
use App\Domain\Port\Repository\HolderRepositoryInterface;
use App\Domain\Port\Repository\NaturalPersonRepositoryInterface;
use App\Application\ReadModel\Holder\CreateHolderRead;
use App\Domain\ValueObject\Document\Email;
use App\Domain\ValueObject\Holder\HolderName;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Domain\ValueObject\Shared\Identifier\HolderId;
use App\Domain\ValueObject\Shared\Identifier\NaturalPersonId;

final readonly class CreateHolderUseCase
{
    public function __construct(
        private GeneratorInterface        $generatorUuid,
        private HolderRepositoryInterface $holderRepository,
        private NaturalPersonRepositoryInterface $naturalPersonRepository,
        private DomainEventPublisher      $domainEventPublisher,
    ){}

    /**
     * @throws HolderAlreadyExistsException when the email is already used, or the natural person already has a holder
     * @throws NaturalPersonNotFoundException when no natural person has this id
     * @throws InvalidValueException when a field breaks a value object invariant
     */
    public function execute(CreateHolderRequest $request) : CreateHolderResponse
    {
        $holderId = HolderId::make($this->generatorUuid->generate());
        $naturalPersonId = NaturalPersonId::make($request->naturalPersonId);
        $birthDate = BirthDate::make($request->birthDate);
        $holderName = HolderName::make($request->holderName);
        $email = Email::make($request->email);

        if (null !== $this->holderRepository->findByEmail($email)) {
            throw new HolderAlreadyExistsException();
        }

        if (null === $this->naturalPersonRepository->findById($naturalPersonId)) {
            throw new NaturalPersonNotFoundException();
        }

        if (null !== $this->holderRepository->findByNaturalPersonId($naturalPersonId)) {
            throw HolderAlreadyExistsException::forNaturalPerson();
        }

        $holder = Holder::create(
            $holderId,
            $naturalPersonId,
            $holderName,
            $birthDate,
            $email
        );

        $this->holderRepository->add($holder);

        $this->domainEventPublisher->publish(HolderCreated::fromHolder($holder));

        return new CreateHolderResponse(
            new CreateHolderRead($holderId->value()),
        );
    }
}
