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
 * The minimum and maximum baseline bandwidth to Amazon EBS, in Mbps. For more information, see Amazon EBS–optimized
 * instances in the Amazon EC2 User Guide.
 */
final class BaselineEbsBandwidthMbps implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#BaselineEbsBandwidthMbps';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MIN;
    private static Schema $SCHEMA_MAX;

    /**
     * @param ?int $min The minimum baseline bandwidth, in Mbps. If this parameter is not specified, there is no minimum
     *        limit.
     * @param ?int $max The maximum baseline bandwidth, in Mbps. If this parameter is not specified, there is no maximum
     *        limit.
     */
    public function __construct(
        public readonly ?int $min = null,
        public readonly ?int $max = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::baselineEbsBandwidthMbps();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MIN = $m[0];
        self::$SCHEMA_MAX = $m[1];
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
        if (isset($this->min)) {
            $serializer->serializeInteger(self::$SCHEMA_MIN, $this->min, 0);
        }
        if (isset($this->max)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX, $this->max, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->min,
            1 => $this->max,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->min,
            $this->max
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
