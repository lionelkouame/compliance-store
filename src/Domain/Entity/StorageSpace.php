<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\StorageSpace\InvalidStorageSpaceStatusTransitionException;
use App\Domain\ValueObject\Shared\Identifier\StorageSpaceId;
use App\Domain\ValueObject\StorageSpace\StorageSpaceCode;
use App\Domain\ValueObject\StorageSpace\StorageSpaceDescription;
use App\Domain\ValueObject\StorageSpace\StorageSpaceName;
use App\Domain\ValueObject\StorageSpace\StorageSpaceStatus;

final readonly class StorageSpace
{
    private function __construct(
        private StorageSpaceId $id,
        private StorageSpaceCode $code,
        private StorageSpaceName $name,
        private StorageSpaceDescription $description,
        private StorageSpaceStatus $status,
        private \DateTimeImmutable $createdAt,
    ) {}

    public static function create(
        StorageSpaceId $id,
        StorageSpaceCode $code,
        StorageSpaceName $name,
        StorageSpaceDescription $description,
    ): self {
        return new self(
            id: $id,
            code: $code,
            name: $name,
            description: $description,
            status: StorageSpaceStatus::Active,
            createdAt: new \DateTimeImmutable('now', new \DateTimeZone('UTC')),
        );
    }

    /**
     * Properties are readonly, so a status change is a new instance rather
     * than a mutation: the repository is responsible for persisting it.
     *
     * @throws InvalidStorageSpaceStatusTransitionException when the lifecycle forbids it
     *                                                      (see {@see StorageSpaceStatus})
     */
    public function withStatus(StorageSpaceStatus $status): self
    {
        if (!$this->status->canTransitionTo($status)) {
            throw InvalidStorageSpaceStatusTransitionException::between($this->status, $status);
        }

        return new self(
            id: $this->id,
            code: $this->code,
            name: $this->name,
            description: $this->description,
            status: $status,
            createdAt: $this->createdAt,
        );
    }

    public function id(): StorageSpaceId
    {
        return $this->id;
    }

    public function code(): StorageSpaceCode
    {
        return $this->code;
    }

    public function name(): StorageSpaceName
    {
        return $this->name;
    }

    public function description(): StorageSpaceDescription
    {
        return $this->description;
    }

    public function status(): StorageSpaceStatus
    {
        return $this->status;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
