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
 * Information about the instance and the AMI used to launch the instance.
 */
final class InstanceImageMetadata implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceImageMetadata';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_LAUNCH_TIME;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_ZONE_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_IMAGE_METADATA;
    private static Schema $SCHEMA_OPERATOR;

    public readonly ?InstanceType $instanceType;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?InstanceType $instanceType The instance type.
     * @param ?float $launchTime The time the instance was launched.
     * @param ?string $availabilityZone The Availability Zone or Local Zone of the instance.
     * @param ?string $zoneId The ID of the Availability Zone or Local Zone of the instance.
     * @param ?InstanceState $state The current state of the instance.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the instance.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?ImageMetadata $imageMetadata Information about the AMI used to launch the instance.
     * @param ?OperatorResponse $operator The entity that manages the instance.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?float $launchTime = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $zoneId = null,
        public readonly ?InstanceState $state = null,
        public readonly ?string $ownerId = null,
        public readonly ?array $tags = null,
        public readonly ?ImageMetadata $imageMetadata = null,
        public readonly ?OperatorResponse $operator = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceImageMetadata();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_LAUNCH_TIME = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[3];
        self::$SCHEMA_ZONE_ID = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_OWNER_ID = $m[6];
        self::$SCHEMA_TAGS = $m[7];
        self::$SCHEMA_IMAGE_METADATA = $m[8];
        self::$SCHEMA_OPERATOR = $m[9];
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
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 1);
        }
        if (isset($this->launchTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAUNCH_TIME, $this->launchTime, 2);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 3);
        }
        if (isset($this->zoneId)) {
            $serializer->serializeString(self::$SCHEMA_ZONE_ID, $this->zoneId, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeStruct(self::$SCHEMA_STATE, $this->state, 5);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
        if (isset($this->imageMetadata)) {
            $serializer->serializeStruct(self::$SCHEMA_IMAGE_METADATA, $this->imageMetadata, 8);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 9);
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
            2 => $this->launchTime,
            3 => $this->availabilityZone,
            4 => $this->zoneId,
            5 => $this->state,
            6 => $this->ownerId,
            7 => $this->tags,
            8 => $this->imageMetadata,
            9 => $this->operator,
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
            $this->launchTime,
            $this->availabilityZone,
            $this->zoneId,
            $this->state,
            $this->ownerId,
            $this->tags,
            $this->imageMetadata,
            $this->operator
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
