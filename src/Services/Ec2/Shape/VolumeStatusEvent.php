<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a volume status event.
 */
final class VolumeStatusEvent implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VolumeStatusEvent';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_EVENT_ID;
    private static Schema $SCHEMA_EVENT_TYPE;
    private static Schema $SCHEMA_NOT_AFTER;
    private static Schema $SCHEMA_NOT_BEFORE;
    private static Schema $SCHEMA_INSTANCE_ID;

    /**
     * @param ?string $description A description of the event.
     * @param ?string $eventId The ID of this event.
     * @param ?string $eventType The type of this event.
     * @param ?float $notAfter The latest end time of the event.
     * @param ?float $notBefore The earliest start time of the event.
     * @param ?string $instanceId The ID of the instance associated with the event.
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $eventId = null,
        public readonly ?string $eventType = null,
        public readonly ?float $notAfter = null,
        public readonly ?float $notBefore = null,
        public readonly ?string $instanceId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumeStatusEvent();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_EVENT_ID = $m[1];
        self::$SCHEMA_EVENT_TYPE = $m[2];
        self::$SCHEMA_NOT_AFTER = $m[3];
        self::$SCHEMA_NOT_BEFORE = $m[4];
        self::$SCHEMA_INSTANCE_ID = $m[5];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 0);
        }
        if (isset($this->eventId)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_ID, $this->eventId, 1);
        }
        if (isset($this->eventType)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_TYPE, $this->eventType, 2);
        }
        if (isset($this->notAfter)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NOT_AFTER, $this->notAfter, 3);
        }
        if (isset($this->notBefore)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NOT_BEFORE, $this->notBefore, 4);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->eventId,
            2 => $this->eventType,
            3 => $this->notAfter,
            4 => $this->notBefore,
            5 => $this->instanceId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->description,
            $this->eventId,
            $this->eventType,
            $this->notAfter,
            $this->notBefore,
            $this->instanceId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
