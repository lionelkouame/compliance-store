<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\AnonymizeHolder;


final readonly class AnonymizeHolderRequest
{
    public function __construct(
        public string $id,
    ) {}
}
