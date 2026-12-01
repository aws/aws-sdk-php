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
 * Information about the Convertible Reserved Instance offering.
 */
final class TargetConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TargetConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_OFFERING_ID;

    /**
     * @param ?int $instanceCount The number of instances the Convertible Reserved Instance offering can be applied to. This
     *        parameter is reserved and cannot be specified in a request
     * @param ?string $offeringId The ID of the Convertible Reserved Instance offering.
     */
    public function __construct(
        public readonly ?int $instanceCount = null,
        public readonly ?string $offeringId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::targetConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_COUNT = $m[0];
        self::$SCHEMA_OFFERING_ID = $m[1];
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
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 0);
        }
        if (isset($this->offeringId)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_ID, $this->offeringId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceCount,
            1 => $this->offeringId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceCount,
            $this->offeringId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
