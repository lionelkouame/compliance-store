<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\GetHolder;

use App\Application\ReadModel\Holder\InfosHolder;

final readonly class GetHolderResponse
{
    public function __construct(
        public InfosHolder $readModel,
    ) {}
}
