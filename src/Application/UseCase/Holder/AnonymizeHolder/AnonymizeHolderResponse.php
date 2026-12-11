<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\AnonymizeHolder;

use App\Application\ReadModel\Holder\InfosHolder;

final readonly class AnonymizeHolderResponse
{
    public function __construct(
        public InfosHolder $readModel,
    ) {}
}
