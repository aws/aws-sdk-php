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
 * Specifies the CIDR ranges and labels to use for cost allocation when the reporting granularity is cidr.
 */
final class FlexCostAllocationCidrRangeSpecifications implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationCidrRangeSpecifications';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PREFIXES_TYPE;
    private static Schema $SCHEMA_PREFIXES;

    /**
     * @param ?string $prefixesType The type of prefixes to use. This parameter is required. Valid values are
     *        source-prefixes and destination-prefixes.
     * @param list<\Aws\Services\Ec2\Shape\FlexCostAllocationCidrMapping>|null $prefixes
     */
    public function __construct(
        public readonly ?string $prefixesType = null,
        public readonly ?array $prefixes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::flexCostAllocationCidrRangeSpecifications();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PREFIXES_TYPE = $m[0];
        self::$SCHEMA_PREFIXES = $m[1];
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
        if (isset($this->prefixesType)) {
            $serializer->serializeString(self::$SCHEMA_PREFIXES_TYPE, $this->prefixesType, 0);
        }
        if (isset($this->prefixes)) {
            $serializer->serializeList(self::$SCHEMA_PREFIXES, $this->prefixes, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->prefixesType,
            1 => $this->prefixes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->prefixesType,
            $this->prefixes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
