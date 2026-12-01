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
 * Describes the configuration of a subnet for a VPC endpoint.
 */
final class SubnetConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SubnetConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_IPV4;
    private static Schema $SCHEMA_IPV6;

    /**
     * @param ?string $subnetId The ID of the subnet.
     * @param ?string $ipv4 The IPv4 address to assign to the endpoint network interface in the subnet. You must provide an
     *        IPv4 address if the VPC endpoint supports IPv4. If you specify an IPv4 address when modifying a VPC endpoint,
     * we
     *        replace the existing endpoint network interface with a new endpoint network interface with this IP address.
     * This
     *        process temporarily disconnects the subnet and the VPC endpoint.
     * @param ?string $ipv6 The IPv6 address to assign to the endpoint network interface in the subnet. You must provide an
     *        IPv6 address if the VPC endpoint supports IPv6. If you specify an IPv6 address when modifying a VPC endpoint,
     * we
     *        replace the existing endpoint network interface with a new endpoint network interface with this IP address.
     * This
     *        process temporarily disconnects the subnet and the VPC endpoint.
     */
    public function __construct(
        public readonly ?string $subnetId = null,
        public readonly ?string $ipv4 = null,
        public readonly ?string $ipv6 = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::subnetConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_ID = $m[0];
        self::$SCHEMA_IPV4 = $m[1];
        self::$SCHEMA_IPV6 = $m[2];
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
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 0);
        }
        if (isset($this->ipv4)) {
            $serializer->serializeString(self::$SCHEMA_IPV4, $this->ipv4, 1);
        }
        if (isset($this->ipv6)) {
            $serializer->serializeString(self::$SCHEMA_IPV6, $this->ipv6, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetId,
            1 => $this->ipv4,
            2 => $this->ipv6,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subnetId,
            $this->ipv4,
            $this->ipv6
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
