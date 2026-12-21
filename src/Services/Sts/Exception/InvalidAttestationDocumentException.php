<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Exception;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\invalidAttestationDocumentReason;
use Smithy\Core\Exception\ErrorFault;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Amazon Web Services STS can't use the attestation document in the request. The reason member says why. Correct the
 * attestation document and then retry the request.
 */
final class InvalidAttestationDocumentException extends StsException implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#InvalidAttestationDocumentException';
    public const AWS_QUERY_ERROR_CODE = 'InvalidAttestationDocument';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE;
    private static Schema $SCHEMA_REASON;

    private readonly ?string $modeledMessage;
    public readonly ?invalidAttestationDocumentReason $reason;

    /**
     * @param ?invalidAttestationDocumentReason $reason Why Amazon Web Services STS can't use the attestation document. The
     *        value is one of the following: providerNotFound – Amazon Web Services STS has no attestation rules for the
     * calling
     *        service, so the calling service can't attest workloads. cannotParse – The document is empty or isn't a
     * single JSON
     *        object. tooLarge – The document is longer than 2,048 characters. This reason is also returned when the
     * context
     *        assertion built from the document is too large to pass to AssumeRole. invalidKey – A key isn't in a valid
     * format.
     *        unexpectedAttestation – The document contains a key that the calling service can't attest. invalidValue –
     * The
     *        document has no keys, or a value is empty, isn't of the type that the key expects, or contains characters that
     * aren't
     *        allowed. duplicateKey – Two keys are the same when you ignore case. This reason is also returned when the
     * document
     *        repeats a key that the workload identity template uses. unresolvedTemplateVariable – The workload identity
     * template
     *        uses an attested value that the document doesn't contain.
     */
    public function __construct(
        ?string $message = null,
        invalidAttestationDocumentReason|string|null $reason = null
    ) {
        parent::__construct($message ?? '', ErrorFault::Client);
        $this->modeledMessage = $message;
        $this->reason = $reason === null || $reason instanceof invalidAttestationDocumentReason ? $reason : invalidAttestationDocumentReason::fromValue($reason);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::invalidAttestationDocumentException();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE = $m[0];
        self::$SCHEMA_REASON = $m[1];
        return self::$SCHEMA = $s;
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->modeledMessage)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->modeledMessage, 0);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->modeledMessage,
            1 => $this->reason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->modeledMessage,
            $this->reason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
