<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\GetHolder;


final readonly class GetHolderRequest
{
    public function __construct(
        public string $id,
    ) {}
}
