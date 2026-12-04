<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\CreateHolder;

use App\Application\Port\Event\DomainEventPublisher;
use App\Application\Port\Service\GeneratorInterface;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Holder;
use App\Domain\Event\Holder\HolderCreated;
use App\Domain\Exception\Holder\HolderAlreadyExistsException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\NaturalPerson\NaturalPersonNotFoundException;
use App\Domain\Port\Repository\HolderRepositoryInterface;
use App\Domain\ReadModel\Holder\CreateHolderRead;
use App\Domain\ValueObject\Document\Email;
use App\Domain\ValueObject\Holder\HolderName;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Domain\ValueObject\Shared\Identifier\HolderId;
use App\Domain\ValueObject\Shared\Identifier\NaturalPersonId;

/**
 * @implements UseCaseInterface<CreateHolderRequest, CreateHolderResponse>
 */
final readonly class CreateHolderUseCase implements UseCaseInterface
{
    public function __construct(
        private GeneratorInterface        $generatorUuid,
        private HolderRepositoryInterface $holderRepository,
        private DomainEventPublisher      $domainEventPublisher,
    ){}

    /**
     * @throws HolderAlreadyExistsException when the email is already used
     * @throws InvalidValueException when a field breaks a value object invariant
     *
     * @var CreateHolderRequest $storeDocumentRequest
     */
    public function execute(UseCaseRequestInterface $storeDocumentRequest) : CreateHolderResponse
    {
        $holderId = HolderId::make($this->generatorUuid->generate());
        $naturalPersonId = NaturalPersonId::make($storeDocumentRequest->naturalPersonId);
        $birthDate = BirthDate::make($storeDocumentRequest->birthDate);
        $holderName = HolderName::make($storeDocumentRequest->holderName);
        $email = Email::make($storeDocumentRequest->email);

        if (null !== $this->holderRepository->findByEmail($email)) {
            throw new HolderAlreadyExistsException();
        }

        if (null !== $this->holderRepository->findByNaturalPersonId($naturalPersonId)) {
            throw new NaturalPersonNotFoundException();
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
            new CreateHolderRead($holderId)
        );
    }
}
