<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains status information for a reputation entity, including the current status, cause description,
 * and timestamp.
 */
final class StatusRecord implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#StatusRecord';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_CAUSE;
    private static Schema $SCHEMA_LAST_UPDATED_TIMESTAMP;

    public readonly ?SendingStatus $status;

    /**
     * @param ?SendingStatus $status The current sending status. This can be one of the following: ENABLED – Sending is
     *        allowed. DISABLED – Sending is prevented. REINSTATED – Sending is allowed even with active reputation
     * findings.
     * @param ?string $cause A description of the reason for the current status, or null if no specific cause is available.
     * @param ?float $lastUpdatedTimestamp The timestamp when this status was last updated.
     */
    public function __construct(
        SendingStatus|string|null $status = null,
        public readonly ?string $cause = null,
        public readonly ?float $lastUpdatedTimestamp = null
    ) {
        $this->status = $status === null || $status instanceof SendingStatus ? $status : SendingStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::statusRecord();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATUS = $m[0];
        self::$SCHEMA_CAUSE = $m[1];
        self::$SCHEMA_LAST_UPDATED_TIMESTAMP = $m[2];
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
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 0);
        }
        if (isset($this->cause)) {
            $serializer->serializeString(self::$SCHEMA_CAUSE, $this->cause, 1);
        }
        if (isset($this->lastUpdatedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATED_TIMESTAMP, $this->lastUpdatedTimestamp, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->status,
            1 => $this->cause,
            2 => $this->lastUpdatedTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->status,
            $this->cause,
            $this->lastUpdatedTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
