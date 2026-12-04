<?php

declare(strict_types=1);

namespace App\Application\UseCase\NaturalPerson\CreateNaturalPerson;

use App\Application\ReadModel\NaturalPerson\IdentifierNaturalPerson;

final readonly class CreateNaturalPersonResponse
{
    public function __construct(
        public IdentifierNaturalPerson $readModel,
    ) {}
}
