<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Exception;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\invalidWorkloadIdentityConfigurationReason;
use Smithy\Core\Exception\ErrorFault;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Amazon Web Services STS can't issue a workload identity context because the workload identity template or workload
 * identity provider has a configuration that Amazon Web Services STS can't use, or that doesn't work with the values in
 * the request. The reason member says why. Ask the administrator of the resource to correct it, and then retry the
 * request.
 */
final class InvalidWorkloadIdentityConfigurationException extends StsException implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#InvalidWorkloadIdentityConfigurationException';
    public const AWS_QUERY_ERROR_CODE = 'InvalidWorkloadIdentityConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE;
    private static Schema $SCHEMA_REASON;

    private readonly ?string $modeledMessage;
    public readonly ?invalidWorkloadIdentityConfigurationReason $reason;

    /**
     * @param ?invalidWorkloadIdentityConfigurationReason $reason Why Amazon Web Services STS can't issue the context. The
     *        value is one of the following: unrenderableTemplate – Amazon Web Services STS can't build a valid workload
     *        identifier. For example, the template uses a condition key that isn't available for the request or that has
     * more than
     *        one value, a value isn't a valid path segment, or the domain of the workload identity provider isn't a valid
     * trust
     *        domain. identifierTooLarge – The workload identifier is longer than 256 characters. caseOnlyDuplicateTagKeys
     * –
     *        The template has tag keys that differ only in case. unsupportedTagKeyCharacters – A tag key on the template
     *        contains a character that Amazon Web Services STS doesn't support.
     */
    public function __construct(
        ?string $message = null,
        invalidWorkloadIdentityConfigurationReason|string|null $reason = null
    ) {
        parent::__construct($message ?? '', ErrorFault::Client);
        $this->modeledMessage = $message;
        $this->reason = $reason === null || $reason instanceof invalidWorkloadIdentityConfigurationReason ? $reason : invalidWorkloadIdentityConfigurationReason::fromValue($reason);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::invalidWorkloadIdentityConfigurationException();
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
