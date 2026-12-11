<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\RequestHolderErasure;


final readonly class RequestHolderErasureRequest
{
    public function __construct(
        public string $id,
    ) {}
}
