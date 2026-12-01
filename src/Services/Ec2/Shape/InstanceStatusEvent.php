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
 * Describes a scheduled event for an instance.
 */
final class InstanceStatusEvent implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceStatusEvent';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_EVENT_ID;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_NOT_AFTER;
    private static Schema $SCHEMA_NOT_BEFORE;
    private static Schema $SCHEMA_NOT_BEFORE_DEADLINE;

    public readonly ?EventCode $code;

    /**
     * @param ?string $instanceEventId The ID of the event.
     * @param ?EventCode $code The event code.
     * @param ?string $description A description of the event. After a scheduled event is completed, it can still be
     *        described for up to a week. If the event has been completed, this description starts with the following text:
     *        [Completed].
     * @param ?float $notAfter The latest scheduled end time for the event.
     * @param ?float $notBefore The earliest scheduled start time for the event.
     * @param ?float $notBeforeDeadline The deadline for starting the event.
     */
    public function __construct(
        public readonly ?string $instanceEventId = null,
        EventCode|string|null $code = null,
        public readonly ?string $description = null,
        public readonly ?float $notAfter = null,
        public readonly ?float $notBefore = null,
        public readonly ?float $notBeforeDeadline = null
    ) {
        $this->code = $code === null || $code instanceof EventCode ? $code : EventCode::fromValue($code);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceStatusEvent();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_EVENT_ID = $m[0];
        self::$SCHEMA_CODE = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_NOT_AFTER = $m[3];
        self::$SCHEMA_NOT_BEFORE = $m[4];
        self::$SCHEMA_NOT_BEFORE_DEADLINE = $m[5];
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
        if (isset($this->instanceEventId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_EVENT_ID, $this->instanceEventId, 0);
        }
        if (isset($this->code)) {
            $serializer->serializeString(self::$SCHEMA_CODE, $this->code->value, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->notAfter)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NOT_AFTER, $this->notAfter, 3);
        }
        if (isset($this->notBefore)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NOT_BEFORE, $this->notBefore, 4);
        }
        if (isset($this->notBeforeDeadline)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NOT_BEFORE_DEADLINE, $this->notBeforeDeadline, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceEventId,
            1 => $this->code,
            2 => $this->description,
            3 => $this->notAfter,
            4 => $this->notBefore,
            5 => $this->notBeforeDeadline,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceEventId,
            $this->code,
            $this->description,
            $this->notAfter,
            $this->notBefore,
            $this->notBeforeDeadline
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
