<?php

declare(strict_types=1);

namespace App\Application\UseCase\NaturalPerson\CreateNaturalPerson;

use App\Application\Port\Service\GeneratorInterface;
use App\Domain\Entity\NaturalPerson;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Repository\NaturalPersonRepositoryInterface;
use App\Application\ReadModel\NaturalPerson\IdentifierNaturalPerson;
use App\Domain\ValueObject\NaturalPerson\FirstName;
use App\Domain\ValueObject\NaturalPerson\Gender;
use App\Domain\ValueObject\NaturalPerson\LastName;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Domain\ValueObject\Shared\Identifier\NaturalPersonId;

final readonly class CreateNaturalPersonUseCase
{
    public function __construct(
        private GeneratorInterface $generatorUuid,
        private NaturalPersonRepositoryInterface $naturalPersonRepository,
    ) {}

    /**
     * @throws InvalidValueException when a field breaks a value object invariant
     */
    public function execute(CreateNaturalPersonRequest $request): CreateNaturalPersonResponse
    {
        $naturalPersonId = NaturalPersonId::make($this->generatorUuid->generate());
        $gender = Gender::fromNullable($request->gender);
        $firstName = FirstName::make($request->firstName);
        $lastName = LastName::make($request->lastName);
        $birthDate = BirthDate::make($request->birthday);

        $naturalPerson = NaturalPerson::create(
            $naturalPersonId,
            $gender,
            $firstName,
            $lastName,
            $birthDate,
        );

        $this->naturalPersonRepository->add($naturalPerson);

        return new CreateNaturalPersonResponse(
            new IdentifierNaturalPerson($naturalPersonId->value()),
        );
    }
}
