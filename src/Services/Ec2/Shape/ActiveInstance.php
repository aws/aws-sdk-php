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
 * Describes a running instance in a Spot Fleet.
 */
final class ActiveInstance implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ActiveInstance';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_SPOT_INSTANCE_REQUEST_ID;
    private static Schema $SCHEMA_INSTANCE_HEALTH;

    public readonly ?InstanceHealthStatus $instanceHealth;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?string $instanceType The instance type.
     * @param ?string $spotInstanceRequestId The ID of the Spot Instance request.
     * @param ?InstanceHealthStatus $instanceHealth The health status of the instance. If the status of either the instance
     *        status check or the system status check is impaired, the health status of the instance is unhealthy.
     * Otherwise, the
     *        health status is healthy.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $spotInstanceRequestId = null,
        InstanceHealthStatus|string|null $instanceHealth = null
    ) {
        $this->instanceHealth = $instanceHealth === null || $instanceHealth instanceof InstanceHealthStatus ? $instanceHealth : InstanceHealthStatus::fromValue($instanceHealth);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::activeInstance();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_SPOT_INSTANCE_REQUEST_ID = $m[2];
        self::$SCHEMA_INSTANCE_HEALTH = $m[3];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 1);
        }
        if (isset($this->spotInstanceRequestId)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_INSTANCE_REQUEST_ID, $this->spotInstanceRequestId, 2);
        }
        if (isset($this->instanceHealth)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_HEALTH, $this->instanceHealth->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->instanceType,
            2 => $this->spotInstanceRequestId,
            3 => $this->instanceHealth,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->instanceType,
            $this->spotInstanceRequestId,
            $this->instanceHealth
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
