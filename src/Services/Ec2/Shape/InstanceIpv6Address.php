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
 * Describes an IPv6 address.
 */
final class InstanceIpv6Address implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceIpv6Address';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPV6_ADDRESS;
    private static Schema $SCHEMA_IS_PRIMARY_IPV6;

    /**
     * @param ?string $ipv6Address The IPv6 address.
     * @param ?bool $isPrimaryIpv6 Determines if an IPv6 address associated with a network interface is the primary IPv6
     *        address. When you enable an IPv6 GUA address to be a primary IPv6, the first IPv6 GUA will be made the primary
     * IPv6
     *        address until the instance is terminated or the network interface is detached. For more information, see
     *        RunInstances.
     */
    public function __construct(
        public readonly ?string $ipv6Address = null,
        public readonly ?bool $isPrimaryIpv6 = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceIpv6Address();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPV6_ADDRESS = $m[0];
        self::$SCHEMA_IS_PRIMARY_IPV6 = $m[1];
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
        if (isset($this->ipv6Address)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_ADDRESS, $this->ipv6Address, 0);
        }
        if (isset($this->isPrimaryIpv6)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_PRIMARY_IPV6, $this->isPrimaryIpv6, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipv6Address,
            1 => $this->isPrimaryIpv6,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipv6Address,
            $this->isPrimaryIpv6
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
