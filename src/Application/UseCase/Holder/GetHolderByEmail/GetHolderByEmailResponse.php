<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\GetHolderByEmail;

use App\Application\ReadModel\Holder\InfosHolder;

final readonly class GetHolderByEmailResponse
{
    public function __construct(
        public InfosHolder $readModel,
    ) {}
}
