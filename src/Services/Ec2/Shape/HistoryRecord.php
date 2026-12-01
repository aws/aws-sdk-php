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
 * Describes an event in the history of the Spot Fleet request.
 */
final class HistoryRecord implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#HistoryRecord';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EVENT_INFORMATION;
    private static Schema $SCHEMA_EVENT_TYPE;
    private static Schema $SCHEMA_TIMESTAMP;

    public readonly ?EventType $eventType;

    /**
     * @param ?EventInformation $eventInformation Information about the event.
     * @param ?EventType $eventType The event type. error - An error with the Spot Fleet request. fleetRequestChange - A
     *        change in the status or configuration of the Spot Fleet request. instanceChange - An instance was launched or
     *        terminated. Information - An informational event.
     * @param ?float $timestamp The date and time of the event, in UTC format (for example, YYYY-MM-DDTHH:MM:SSZ).
     */
    public function __construct(
        public readonly ?EventInformation $eventInformation = null,
        EventType|string|null $eventType = null,
        public readonly ?float $timestamp = null
    ) {
        $this->eventType = $eventType === null || $eventType instanceof EventType ? $eventType : EventType::fromValue($eventType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::historyRecord();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EVENT_INFORMATION = $m[0];
        self::$SCHEMA_EVENT_TYPE = $m[1];
        self::$SCHEMA_TIMESTAMP = $m[2];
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
        if (isset($this->eventInformation)) {
            $serializer->serializeStruct(self::$SCHEMA_EVENT_INFORMATION, $this->eventInformation, 0);
        }
        if (isset($this->eventType)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_TYPE, $this->eventType->value, 1);
        }
        if (isset($this->timestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TIMESTAMP, $this->timestamp, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->eventInformation,
            1 => $this->eventType,
            2 => $this->timestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->eventInformation,
            $this->eventType,
            $this->timestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
