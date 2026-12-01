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
 * Describes the modification request/s.
 */
final class ReservedInstancesModificationResult implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedInstancesModificationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESERVED_INSTANCES_ID;
    private static Schema $SCHEMA_TARGET_CONFIGURATION;

    /**
     * @param ?string $reservedInstancesId The ID for the Reserved Instances that were created as part of the modification
     *        request. This field is only available when the modification is fulfilled.
     * @param ?ReservedInstancesConfiguration $targetConfiguration The target Reserved Instances configurations supplied as
     *        part of the modification request.
     */
    public function __construct(
        public readonly ?string $reservedInstancesId = null,
        public readonly ?ReservedInstancesConfiguration $targetConfiguration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservedInstancesModificationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESERVED_INSTANCES_ID = $m[0];
        self::$SCHEMA_TARGET_CONFIGURATION = $m[1];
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
        if (isset($this->reservedInstancesId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_ID, $this->reservedInstancesId, 0);
        }
        if (isset($this->targetConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_TARGET_CONFIGURATION, $this->targetConfiguration, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reservedInstancesId,
            1 => $this->targetConfiguration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reservedInstancesId,
            $this->targetConfiguration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
