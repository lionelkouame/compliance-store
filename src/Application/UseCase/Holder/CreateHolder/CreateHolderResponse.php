<?php

declare(strict_types=1);

namespace App\Application\UseCase\Holder\CreateHolder;

use App\Application\ReadModel\Holder\CreateHolderRead;

final readonly class CreateHolderResponse
{
    public function __construct(
        public CreateHolderRead $readModel,
    ){}
}
