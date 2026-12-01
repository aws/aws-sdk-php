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
 * Contains information about an IP address CIDR registered at an internet registry and associated with an IPAM.
 */
final class IpamInternetRegistryAssociationCidr implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamInternetRegistryAssociationCidr';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_LAST_OBSERVED_AT;

    /**
     * @param ?string $cidr The IP address prefix in CIDR notation.
     * @param ?float $lastObservedAt The time when the CIDR was last observed at the internet registry.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?float $lastObservedAt = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamInternetRegistryAssociationCidr();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_LAST_OBSERVED_AT = $m[1];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 0);
        }
        if (isset($this->lastObservedAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_OBSERVED_AT, $this->lastObservedAt, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->lastObservedAt,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidr,
            $this->lastObservedAt
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
