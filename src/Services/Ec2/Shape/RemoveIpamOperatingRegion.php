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
 * Remove an operating Region from an IPAM. Operating Regions are Amazon Web Services Regions where the IPAM is allowed
 * to manage IP address CIDRs. IPAM only discovers and monitors resources in the Amazon Web Services Regions you select
 * as operating Regions. For more information about operating Regions, see Create an IPAM in the Amazon VPC IPAM User
 * Guide
 */
final class RemoveIpamOperatingRegion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RemoveIpamOperatingRegion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REGION_NAME;

    /**
     * @param ?string $regionName The name of the operating Region you want to remove.
     */
    public function __construct(
        public readonly ?string $regionName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::removeIpamOperatingRegion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REGION_NAME = $m[0];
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
        if (isset($this->regionName)) {
            $serializer->serializeString(self::$SCHEMA_REGION_NAME, $this->regionName, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->regionName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->regionName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
