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
 * The instance types offered.
 */
final class InstanceTypeOffering implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceTypeOffering';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_LOCATION_TYPE;
    private static Schema $SCHEMA_LOCATION;

    public readonly ?InstanceType $instanceType;
    public readonly ?LocationType $locationType;

    /**
     * @param ?InstanceType $instanceType The instance type. For more information, see Instance types in the Amazon EC2 User
     *        Guide.
     * @param ?LocationType $locationType The location type.
     * @param ?string $location The identifier for the location. This depends on the location type. For example, if the
     *        location type is region, the location is the Region code (for example, us-east-2.)
     */
    public function __construct(
        InstanceType|string|null $instanceType = null,
        LocationType|string|null $locationType = null,
        public readonly ?string $location = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->locationType = $locationType === null || $locationType instanceof LocationType ? $locationType : LocationType::fromValue($locationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceTypeOffering();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_TYPE = $m[0];
        self::$SCHEMA_LOCATION_TYPE = $m[1];
        self::$SCHEMA_LOCATION = $m[2];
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
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 0);
        }
        if (isset($this->locationType)) {
            $serializer->serializeString(self::$SCHEMA_LOCATION_TYPE, $this->locationType->value, 1);
        }
        if (isset($this->location)) {
            $serializer->serializeString(self::$SCHEMA_LOCATION, $this->location, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceType,
            1 => $this->locationType,
            2 => $this->location,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceType,
            $this->locationType,
            $this->location
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
