<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Exception;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Exception\ErrorFault;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The request was rejected because service-linked roles are protected Amazon Web Services resources. Only the service
 * that depends on the service-linked role can modify or delete the role on your behalf. The error message includes the
 * name of the service that depends on this service-linked role. You must request the change through that service.
 */
final class UnmodifiableEntityException extends IamException implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UnmodifiableEntityException';
    public const AWS_QUERY_ERROR_CODE = 'UnmodifiableEntity';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE;

    private readonly ?string $modeledMessage;

    public function __construct(
        ?string $message = null
    ) {
        parent::__construct($message ?? '', ErrorFault::Client);
        $this->modeledMessage = $message;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::unmodifiableEntityException();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE = $m[0];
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
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->modeledMessage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->modeledMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
