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
 * Describes an instance running on a Dedicated Host.
 */
final class HostInstance implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#HostInstance';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_OWNER_ID;

    /**
     * @param ?string $instanceId The ID of instance that is running on the Dedicated Host.
     * @param ?string $instanceType The instance type (for example, m3.medium) of the running instance.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the instance.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $ownerId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::hostInstance();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_OWNER_ID = $m[2];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 2);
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
            2 => $this->ownerId,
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
            $this->ownerId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
