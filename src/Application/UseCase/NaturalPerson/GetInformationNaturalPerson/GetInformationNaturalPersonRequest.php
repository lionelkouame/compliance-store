<?php

declare(strict_types=1);

namespace App\Application\UseCase\NaturalPerson\GetInformationNaturalPerson;


final readonly class GetInformationNaturalPersonRequest
{
    public function __construct(
        public string $identifier,
    ) {}
}
