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
 * Describes a private IPv4 address.
 */
final class InstancePrivateIpAddress implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstancePrivateIpAddress';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATION;
    private static Schema $SCHEMA_PRIMARY;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;

    /**
     * @param ?InstanceNetworkInterfaceAssociation $association The association information for an Elastic IP address for
     *        the network interface.
     * @param ?bool $primary Indicates whether this IPv4 address is the primary private IP address of the network interface.
     * @param ?string $privateDnsName The private IPv4 DNS name.
     * @param ?string $privateIpAddress The private IPv4 address of the network interface.
     */
    public function __construct(
        public readonly ?InstanceNetworkInterfaceAssociation $association = null,
        public readonly ?bool $primary = null,
        public readonly ?string $privateDnsName = null,
        public readonly ?string $privateIpAddress = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instancePrivateIpAddress();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATION = $m[0];
        self::$SCHEMA_PRIMARY = $m[1];
        self::$SCHEMA_PRIVATE_DNS_NAME = $m[2];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[3];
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
        if (isset($this->association)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSOCIATION, $this->association, 0);
        }
        if (isset($this->primary)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRIMARY, $this->primary, 1);
        }
        if (isset($this->privateDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_NAME, $this->privateDnsName, 2);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->association,
            1 => $this->primary,
            2 => $this->privateDnsName,
            3 => $this->privateIpAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->association,
            $this->primary,
            $this->privateDnsName,
            $this->privateIpAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
