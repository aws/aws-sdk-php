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
 * Specify an instance family to use as the baseline reference for CPU performance. All instance types that match your
 * specified attributes will be compared against the CPU performance of the referenced instance family, regardless of
 * CPU manufacturer or architecture. Currently, only one instance family can be specified in the list.
 */
final class PerformanceFactorReferenceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PerformanceFactorReferenceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_FAMILY;

    /**
     * @param ?string $instanceFamily The instance family to use as a baseline reference. Ensure that you specify the
     *        correct value for the instance family. The instance family is everything before the period (.) in the instance
     * type
     *        name. For example, in the instance type c6i.large, the instance family is c6i, not c6. For more information,
     * see
     *        Amazon EC2 instance type naming conventions in Amazon EC2 Instance Types. The following instance families are
     * not
     *        supported for performance protection: c1 g3 | g3s hpc7g m1 | m2 mac1 | mac2 | mac2-m1ultra | mac2-m2 |
     * mac2-m2pro
     *        p3dn | p4d | p5 t1 u-12tb1 | u-18tb1 | u-24tb1 | u-3tb1 | u-6tb1 | u-9tb1 | u7i-12tb | u7in-16tb | u7in-24tb |
     *        u7in-32tb If you enable performance protection by specifying a supported instance family, the returned
     * instance types
     *        will exclude the above unsupported instance families. If you specify an unsupported instance family as a value
     * for
     *        baseline performance, the API returns an empty response for GetInstanceTypesFromInstanceRequirements and an
     * exception
     *        for CreateFleet, RequestSpotFleet, ModifyFleet, and ModifySpotFleetRequest.
     */
    public function __construct(
        public readonly ?string $instanceFamily = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::performanceFactorReferenceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_FAMILY = $m[0];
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
        if (isset($this->instanceFamily)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_FAMILY, $this->instanceFamily, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceFamily,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceFamily
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
