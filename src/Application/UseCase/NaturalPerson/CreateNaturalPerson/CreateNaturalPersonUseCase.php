<?php

declare(strict_types=1);

namespace App\Application\UseCase\NaturalPerson\CreateNaturalPerson;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\NaturalPerson;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Repository\NaturalPersonRepositoryInterface;
use App\Domain\Port\Service\GeneratorInterface;
use App\Domain\ReadModel\NaturalPerson\IdentifierNaturalPerson;
use App\Domain\ValueObject\NaturalPerson\FirstName;
use App\Domain\ValueObject\NaturalPerson\Gender;
use App\Domain\ValueObject\NaturalPerson\LastName;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Domain\ValueObject\Shared\Identifier\NaturalPersonId;

/**
 * @implements UseCaseInterface<CreateNaturalPersonRequest, CreateNaturalPersonResponse>
 */
final readonly class CreateNaturalPersonUseCase implements UseCaseInterface
{
    public function __construct(
        private GeneratorInterface $generatorUuid,
        private NaturalPersonRepositoryInterface $naturalPersonRepository,
    ) {}

    /**
     * @throws InvalidValueException when a field breaks a value object invariant
     */
    public function execute(UseCaseRequestInterface $createStorageSpaceDocumentRequest): CreateNaturalPersonResponse
    {
        $naturalPersonId = NaturalPersonId::make($this->generatorUuid->generate());
        $gender = Gender::fromNullable($createStorageSpaceDocumentRequest->gender);
        $firstName = FirstName::make($createStorageSpaceDocumentRequest->firstName);
        $lastName = LastName::make($createStorageSpaceDocumentRequest->lastName);
        $birthDate = BirthDate::make($createStorageSpaceDocumentRequest->birthday);

        $naturalPerson = NaturalPerson::create(
            $naturalPersonId,
            $gender,
            $firstName,
            $lastName,
            $birthDate,
        );

        $this->naturalPersonRepository->add($naturalPerson);

        return new CreateNaturalPersonResponse(
            new IdentifierNaturalPerson($naturalPersonId),
        );
    }
}
