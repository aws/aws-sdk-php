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
 * The minimum and maximum amount of network bandwidth, in gigabits per second (Gbps). Setting the minimum bandwidth
 * does not guarantee that your instance will achieve the minimum bandwidth. Amazon EC2 will identify instance types
 * that support the specified minimum bandwidth, but the actual bandwidth of your instance might go below the specified
 * minimum at times. For more information, see Available instance bandwidth in the Amazon EC2 User Guide.
 */
final class NetworkBandwidthGbps implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkBandwidthGbps';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MIN;
    private static Schema $SCHEMA_MAX;

    /**
     * @param ?float $min The minimum amount of network bandwidth, in Gbps. If this parameter is not specified, there is no
     *        minimum limit.
     * @param ?float $max The maximum amount of network bandwidth, in Gbps. If this parameter is not specified, there is no
     *        maximum limit.
     */
    public function __construct(
        public readonly ?float $min = null,
        public readonly ?float $max = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkBandwidthGbps();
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
            $serializer->serializeFloat(self::$SCHEMA_MIN, $this->min, 0);
        }
        if (isset($this->max)) {
            $serializer->serializeFloat(self::$SCHEMA_MAX, $this->max, 1);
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
