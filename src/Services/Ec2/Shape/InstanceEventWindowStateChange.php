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
 * The state of the event window.
 */
final class InstanceEventWindowStateChange implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceEventWindowStateChange';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_EVENT_WINDOW_ID;
    private static Schema $SCHEMA_STATE;

    public readonly ?InstanceEventWindowState $state;

    /**
     * @param ?string $instanceEventWindowId The ID of the event window.
     * @param ?InstanceEventWindowState $state The current state of the event window.
     */
    public function __construct(
        public readonly ?string $instanceEventWindowId = null,
        InstanceEventWindowState|string|null $state = null
    ) {
        $this->state = $state === null || $state instanceof InstanceEventWindowState ? $state : InstanceEventWindowState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceEventWindowStateChange();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_EVENT_WINDOW_ID = $m[0];
        self::$SCHEMA_STATE = $m[1];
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
        if (isset($this->instanceEventWindowId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_EVENT_WINDOW_ID, $this->instanceEventWindowId, 0);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceEventWindowId,
            1 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceEventWindowId,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
