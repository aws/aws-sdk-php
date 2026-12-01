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
 * Describes the instance type compatibility rules for an AMI, including lists of supported and unsupported instance
 * type patterns.
 */
final class InstanceTypeSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceTypeSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUPPORTED_INSTANCE_TYPES;
    private static Schema $SCHEMA_UNSUPPORTED_INSTANCE_TYPES;

    /**
     * @param list<\Aws\Services\Ec2\Shape\InstanceTypeItem>|null $supportedInstanceTypes
     * @param list<\Aws\Services\Ec2\Shape\InstanceTypeItem>|null $unsupportedInstanceTypes
     */
    public function __construct(
        public readonly ?array $supportedInstanceTypes = null,
        public readonly ?array $unsupportedInstanceTypes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceTypeSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUPPORTED_INSTANCE_TYPES = $m[0];
        self::$SCHEMA_UNSUPPORTED_INSTANCE_TYPES = $m[1];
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
        if (isset($this->supportedInstanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_INSTANCE_TYPES, $this->supportedInstanceTypes, 0);
        }
        if (isset($this->unsupportedInstanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_UNSUPPORTED_INSTANCE_TYPES, $this->unsupportedInstanceTypes, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->supportedInstanceTypes,
            1 => $this->unsupportedInstanceTypes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->supportedInstanceTypes,
            $this->unsupportedInstanceTypes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
