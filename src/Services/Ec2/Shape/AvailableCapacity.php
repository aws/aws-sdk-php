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
 * The capacity information for instances that can be launched onto the Dedicated Host.
 */
final class AvailableCapacity implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AvailableCapacity';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABLE_INSTANCE_CAPACITY;
    private static Schema $SCHEMA_AVAILABLE_V_CPUS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\InstanceCapacity>|null $availableInstanceCapacity
     * @param ?int $availableVCpus The number of vCPUs available for launching instances onto the Dedicated Host.
     */
    public function __construct(
        public readonly ?array $availableInstanceCapacity = null,
        public readonly ?int $availableVCpus = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::availableCapacity();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABLE_INSTANCE_CAPACITY = $m[0];
        self::$SCHEMA_AVAILABLE_V_CPUS = $m[1];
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
        if (isset($this->availableInstanceCapacity)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABLE_INSTANCE_CAPACITY, $this->availableInstanceCapacity, 0);
        }
        if (isset($this->availableVCpus)) {
            $serializer->serializeInteger(self::$SCHEMA_AVAILABLE_V_CPUS, $this->availableVCpus, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availableInstanceCapacity,
            1 => $this->availableVCpus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availableInstanceCapacity,
            $this->availableVCpus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
