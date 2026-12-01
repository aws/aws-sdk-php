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
 * Maps a CIDR range to a label for cost allocation reporting.
 */
final class FlexCostAllocationCidrMapping implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationCidrMapping';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR_RANGE;
    private static Schema $SCHEMA_CIDR_LABEL;

    /**
     * @param ?string $cidrRange The CIDR range. This parameter is required.
     * @param ?string $cidrLabel The label to assign to the CIDR range. The label can be up to 64 characters long. It can
     *        contain letters, numbers, hyphens (-), and underscores (_), and must start with a letter or a number. This
     * parameter
     *        is required.
     */
    public function __construct(
        public readonly ?string $cidrRange = null,
        public readonly ?string $cidrLabel = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::flexCostAllocationCidrMapping();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR_RANGE = $m[0];
        self::$SCHEMA_CIDR_LABEL = $m[1];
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
        if (isset($this->cidrRange)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_RANGE, $this->cidrRange, 0);
        }
        if (isset($this->cidrLabel)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_LABEL, $this->cidrLabel, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidrRange,
            1 => $this->cidrLabel,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidrRange,
            $this->cidrLabel
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
