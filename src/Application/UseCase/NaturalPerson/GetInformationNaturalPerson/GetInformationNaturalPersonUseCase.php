<?php

declare(strict_types=1);

namespace App\Application\UseCase\NaturalPerson\GetInformationNaturalPerson;

use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\NaturalPerson\NaturalPersonNotFoundException;
use App\Domain\Port\Repository\NaturalPersonRepositoryInterface;
use App\Application\ReadModel\NaturalPerson\InfosNaturalPerson;
use App\Domain\ValueObject\Shared\Identifier\NaturalPersonId;

final readonly class GetInformationNaturalPersonUseCase
{
    public function __construct(
        private NaturalPersonRepositoryInterface $naturalPersonRepository,
    ) {}

    /**
     * @throws NaturalPersonNotFoundException when no natural person has this id
     * @throws InvalidValueException when the identifier is malformed
     */
    public function execute(GetInformationNaturalPersonRequest $request): GetInformationNaturalPersonResponse
    {
        $naturalPerson = $this->naturalPersonRepository->findById(
            NaturalPersonId::make($request->identifier),
        );

        if (null === $naturalPerson) {
            throw new NaturalPersonNotFoundException();
        }

        return new GetInformationNaturalPersonResponse(InfosNaturalPerson::fromEntity($naturalPerson));
    }
}
