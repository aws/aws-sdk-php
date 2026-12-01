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
 * The event window.
 */
final class InstanceEventWindow implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceEventWindow';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_EVENT_WINDOW_ID;
    private static Schema $SCHEMA_TIME_RANGES;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_CRON_EXPRESSION;
    private static Schema $SCHEMA_ASSOCIATION_TARGET;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?InstanceEventWindowState $state;

    /**
     * @param ?string $instanceEventWindowId The ID of the event window.
     * @param list<\Aws\Services\Ec2\Shape\InstanceEventWindowTimeRange>|null $timeRanges
     * @param ?string $name The name of the event window.
     * @param ?string $cronExpression The cron expression defined for the event window.
     * @param ?InstanceEventWindowAssociationTarget $associationTarget One or more targets associated with the event window.
     * @param ?InstanceEventWindowState $state The current state of the event window.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $instanceEventWindowId = null,
        public readonly ?array $timeRanges = null,
        public readonly ?string $name = null,
        public readonly ?string $cronExpression = null,
        public readonly ?InstanceEventWindowAssociationTarget $associationTarget = null,
        InstanceEventWindowState|string|null $state = null,
        public readonly ?array $tags = null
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
        $s = Schemas::instanceEventWindow();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_EVENT_WINDOW_ID = $m[0];
        self::$SCHEMA_TIME_RANGES = $m[1];
        self::$SCHEMA_NAME = $m[2];
        self::$SCHEMA_CRON_EXPRESSION = $m[3];
        self::$SCHEMA_ASSOCIATION_TARGET = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->timeRanges)) {
            $serializer->serializeList(self::$SCHEMA_TIME_RANGES, $this->timeRanges, 1);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 2);
        }
        if (isset($this->cronExpression)) {
            $serializer->serializeString(self::$SCHEMA_CRON_EXPRESSION, $this->cronExpression, 3);
        }
        if (isset($this->associationTarget)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSOCIATION_TARGET, $this->associationTarget, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceEventWindowId,
            1 => $this->timeRanges,
            2 => $this->name,
            3 => $this->cronExpression,
            4 => $this->associationTarget,
            5 => $this->state,
            6 => $this->tags,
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
            $this->timeRanges,
            $this->name,
            $this->cronExpression,
            $this->associationTarget,
            $this->state,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
