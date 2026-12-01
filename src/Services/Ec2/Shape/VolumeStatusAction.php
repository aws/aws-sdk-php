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
 * Describes a volume status operation code.
 */
final class VolumeStatusAction implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VolumeStatusAction';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_EVENT_ID;
    private static Schema $SCHEMA_EVENT_TYPE;

    /**
     * @param ?string $code The code identifying the operation, for example, enable-volume-io.
     * @param ?string $description A description of the operation.
     * @param ?string $eventId The ID of the event associated with this operation.
     * @param ?string $eventType The event type associated with this operation.
     */
    public function __construct(
        public readonly ?string $code = null,
        public readonly ?string $description = null,
        public readonly ?string $eventId = null,
        public readonly ?string $eventType = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumeStatusAction();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_EVENT_ID = $m[2];
        self::$SCHEMA_EVENT_TYPE = $m[3];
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
        if (isset($this->code)) {
            $serializer->serializeString(self::$SCHEMA_CODE, $this->code, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->eventId)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_ID, $this->eventId, 2);
        }
        if (isset($this->eventType)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_TYPE, $this->eventType, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->code,
            1 => $this->description,
            2 => $this->eventId,
            3 => $this->eventType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->code,
            $this->description,
            $this->eventId,
            $this->eventType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
