<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Exception;

use Aws\Services\SsoOidc\Schemas;
use Aws\Services\SsoOidc\Shape\InvalidRequestExceptionReason;
use Smithy\Core\Exception\ErrorFault;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Indicates that something is wrong with the input to the request. For example, a required parameter might be missing
 * or out of range.
 */
final class InvalidRequestException extends SsoOidcException implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ssooidc#InvalidRequestException';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ERROR;
    private static Schema $SCHEMA_REASON;
    private static Schema $SCHEMA_ERROR_DESCRIPTION;

    public readonly ?InvalidRequestExceptionReason $reason;

    /**
     * @param ?string $error Single error code. For this exception the value will be invalid_request.
     * @param ?InvalidRequestExceptionReason $reason A string that uniquely identifies a reason for the error.
     * @param ?string $error_description Human-readable text providing additional information, used to assist the client
     *        developer in understanding the error that occurred.
     */
    public function __construct(
        public readonly ?string $error = null,
        InvalidRequestExceptionReason|string|null $reason = null,
        public readonly ?string $error_description = null
    ) {
        parent::__construct('', ErrorFault::Client);
        $this->reason = $reason === null || $reason instanceof InvalidRequestExceptionReason ? $reason : InvalidRequestExceptionReason::fromValue($reason);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::invalidRequestException();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ERROR = $m[0];
        self::$SCHEMA_REASON = $m[1];
        self::$SCHEMA_ERROR_DESCRIPTION = $m[2];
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
        if (isset($this->error)) {
            $serializer->serializeString(self::$SCHEMA_ERROR, $this->error, 0);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason->value, 1);
        }
        if (isset($this->error_description)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_DESCRIPTION, $this->error_description, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->error,
            1 => $this->reason,
            2 => $this->error_description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->error,
            $this->reason,
            $this->error_description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
