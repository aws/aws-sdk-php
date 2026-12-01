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
 * Information about the number of instances that can be launched onto the Dedicated Host.
 */
final class InstanceCapacity implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceCapacity';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABLE_CAPACITY;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_TOTAL_CAPACITY;

    /**
     * @param ?int $availableCapacity The number of instances that can be launched onto the Dedicated Host based on the
     *        host's available capacity.
     * @param ?string $instanceType The instance type supported by the Dedicated Host.
     * @param ?int $totalCapacity The total number of instances that can be launched onto the Dedicated Host if there are no
     *        instances running on it.
     */
    public function __construct(
        public readonly ?int $availableCapacity = null,
        public readonly ?string $instanceType = null,
        public readonly ?int $totalCapacity = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceCapacity();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABLE_CAPACITY = $m[0];
        self::$SCHEMA_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_TOTAL_CAPACITY = $m[2];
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
        if (isset($this->availableCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_AVAILABLE_CAPACITY, $this->availableCapacity, 0);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 1);
        }
        if (isset($this->totalCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_CAPACITY, $this->totalCapacity, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availableCapacity,
            1 => $this->instanceType,
            2 => $this->totalCapacity,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availableCapacity,
            $this->instanceType,
            $this->totalCapacity
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
