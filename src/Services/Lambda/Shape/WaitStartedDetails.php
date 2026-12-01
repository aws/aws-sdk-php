<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Details about a wait operation that has started.
 */
final class WaitStartedDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#WaitStartedDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DURATION;
    private static Schema $SCHEMA_SCHEDULED_END_TIMESTAMP;

    /**
     * @param ?int $duration The duration to wait, in seconds.
     * @param ?float $scheduledEndTimestamp The date and time when the wait operation is scheduled to complete, in ISO-8601
     *        format (YYYY-MM-DDThh:mm:ss.sTZD).
     */
    public function __construct(
        public readonly ?int $duration = null,
        public readonly ?float $scheduledEndTimestamp = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::waitStartedDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DURATION = $m[0];
        self::$SCHEMA_SCHEDULED_END_TIMESTAMP = $m[1];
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
        if (isset($this->duration)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION, $this->duration, 0);
        }
        if (isset($this->scheduledEndTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SCHEDULED_END_TIMESTAMP, $this->scheduledEndTimestamp, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->duration,
            1 => $this->scheduledEndTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->duration,
            $this->scheduledEndTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
