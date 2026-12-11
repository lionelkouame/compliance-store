<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\CreateHolder;


final readonly class CreateHolderRequest
{
    public function __construct(
        public string $holderName,
        public string $naturalPersonId,
        public string $birthDate,
        public string $email,
    ){}
}
