<?php

declare(strict_types=1);

namespace App\Application\UseCase\NaturalPerson\CreateNaturalPerson;


final readonly class CreateNaturalPersonRequest
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $birthday,
        public ?string $gender = null,
    ) {}
}
