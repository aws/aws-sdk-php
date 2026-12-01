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
 * The Spot placement score for this Region or Availability Zone. The score is calculated based on the assumption that
 * the capacity-optimized allocation strategy is used and that all of the Availability Zones in the Region can be used.
 */
final class SpotPlacementScore implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotPlacementScore';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REGION;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_SCORE;

    /**
     * @param ?string $region The Region.
     * @param ?string $availabilityZoneId The Availability Zone.
     * @param ?int $score The placement score, on a scale from 1 to 10. A score of 10 indicates that your Spot request is
     *        highly likely to succeed in this Region or Availability Zone. A score of 1 indicates that your Spot request is
     * not
     *        likely to succeed.
     */
    public function __construct(
        public readonly ?string $region = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?int $score = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotPlacementScore();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REGION = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_SCORE = $m[2];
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
        if (isset($this->region)) {
            $serializer->serializeString(self::$SCHEMA_REGION, $this->region, 0);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 1);
        }
        if (isset($this->score)) {
            $serializer->serializeInteger(self::$SCHEMA_SCORE, $this->score, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->region,
            1 => $this->availabilityZoneId,
            2 => $this->score,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->region,
            $this->availabilityZoneId,
            $this->score
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
