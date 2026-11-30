<?php

declare(strict_types=1);

namespace App\Application\UseCase\IdentityDocument\RegisterIdentityDocument;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\IdentityDocument;
use App\Domain\Exception\IdentityDocument\IdentityDocumentAlreadyExistsException;
use App\Domain\Exception\IdentityDocument\IdentityDocumentExpiredException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Repository\IdentityDocumentRepositoryInterface;
use App\Domain\Port\Service\IdentityDocumentIdGeneratorInterface;
use App\Domain\ReadModel\IdentityDocument\InfosIdentityDocument;
use App\Domain\ValueObject\Document\IdentityDocumentType;
use App\Domain\ValueObject\IdentityDocument\ExpiryDate;
use App\Domain\ValueObject\IdentityDocument\IdentityDocumentNumber;
use App\Domain\ValueObject\Shared\Generic\CountryCode;

/**
 * @implements UseCaseInterface<RegisterIdentityDocumentRequest, RegisterIdentityDocumentResponse>
 */
final readonly class RegisterIdentityDocumentUseCase implements UseCaseInterface
{
    public function __construct(
        private IdentityDocumentRepositoryInterface $identityDocuments,
        private IdentityDocumentIdGeneratorInterface $idGenerator,
    ) {}

    /**
     * @throws IdentityDocumentAlreadyExistsException when the document is already registered
     * @throws IdentityDocumentExpiredException when the document has already expired
     * @throws InvalidValueException when a field breaks a value object invariant
     */
    public function execute(UseCaseRequestInterface $createStorageSpaceDocumentRequest): RegisterIdentityDocumentResponse
    {
        /** @var RegisterIdentityDocumentRequest $createStorageSpaceDocumentRequest */
        $type = IdentityDocumentType::fromString($createStorageSpaceDocumentRequest->type);
        $country = new CountryCode($createStorageSpaceDocumentRequest->country);
        $number = new IdentityDocumentNumber($createStorageSpaceDocumentRequest->number);

        if (null !== $this->identityDocuments->findByNumber($type, $country, $number)) {
            throw IdentityDocumentAlreadyExistsException::withType($type, $country);
        }

        $identityDocument = IdentityDocument::create(
            id: $this->idGenerator->generate(),
            type: $type,
            country: $country,
            number: $number,
            expiresAt: ExpiryDate::make($createStorageSpaceDocumentRequest->expiresAt),
        );

        $this->identityDocuments->add($identityDocument);

        return new RegisterIdentityDocumentResponse(new InfosIdentityDocument(
            id: $identityDocument->id(),
            type: $identityDocument->type(),
            country: $identityDocument->country(),
            number: $identityDocument->number(),
            expiresAt: $identityDocument->expiresAt(),
            createdAt: $identityDocument->createdAt(),
        ));
    }
}
