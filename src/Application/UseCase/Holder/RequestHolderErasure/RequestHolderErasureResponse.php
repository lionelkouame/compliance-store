<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\RequestHolderErasure;

use App\Application\ReadModel\Holder\InfosHolder;

final readonly class RequestHolderErasureResponse
{
    public function __construct(
        public InfosHolder $readModel,
    ) {}
}
