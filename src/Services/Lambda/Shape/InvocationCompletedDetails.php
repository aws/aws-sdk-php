<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Details about a function invocation that completed.
 */
final class InvocationCompletedDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#InvocationCompletedDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_START_TIMESTAMP;
    private static Schema $SCHEMA_END_TIMESTAMP;
    private static Schema $SCHEMA_REQUEST_ID;
    private static Schema $SCHEMA_ERROR;

    /**
     * @param ?float $startTimestamp The date and time when the invocation started, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?float $endTimestamp The date and time when the invocation ended, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?string $requestId The request ID for the invocation.
     * @param ?EventError $error Details about the invocation failure.
     */
    public function __construct(
        public readonly ?float $startTimestamp = null,
        public readonly ?float $endTimestamp = null,
        public readonly ?string $requestId = null,
        public readonly ?EventError $error = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::invocationCompletedDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_START_TIMESTAMP = $m[0];
        self::$SCHEMA_END_TIMESTAMP = $m[1];
        self::$SCHEMA_REQUEST_ID = $m[2];
        self::$SCHEMA_ERROR = $m[3];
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
        if (isset($this->startTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIMESTAMP, $this->startTimestamp, 0);
        }
        if (isset($this->endTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIMESTAMP, $this->endTimestamp, 1);
        }
        if (isset($this->requestId)) {
            $serializer->serializeString(self::$SCHEMA_REQUEST_ID, $this->requestId, 2);
        }
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->startTimestamp,
            1 => $this->endTimestamp,
            2 => $this->requestId,
            3 => $this->error,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->startTimestamp,
            $this->endTimestamp,
            $this->requestId,
            $this->error
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
