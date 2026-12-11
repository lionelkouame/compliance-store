<?php

declare(strict_types=1);

namespace App\Application\UseCase\NaturalPerson\GetInformationNaturalPerson;

use App\Application\ReadModel\NaturalPerson\InfosNaturalPerson;

final readonly class GetInformationNaturalPersonResponse
{
    public function __construct(
        public InfosNaturalPerson $readModel,
    ) {}
}
