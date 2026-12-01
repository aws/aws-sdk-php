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
 * Describes association information for an Elastic IP address (IPv4).
 */
final class InstanceNetworkInterfaceAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceNetworkInterfaceAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CARRIER_IP;
    private static Schema $SCHEMA_CUSTOMER_OWNED_IP;
    private static Schema $SCHEMA_IP_OWNER_ID;
    private static Schema $SCHEMA_PUBLIC_DNS_NAME;
    private static Schema $SCHEMA_PUBLIC_IP;

    /**
     * @param ?string $carrierIp The carrier IP address associated with the network interface.
     * @param ?string $customerOwnedIp The customer-owned IP address associated with the network interface.
     * @param ?string $ipOwnerId The ID of the owner of the Elastic IP address.
     * @param ?string $publicDnsName The public DNS name.
     * @param ?string $publicIp The public IP address or Elastic IP address bound to the network interface.
     */
    public function __construct(
        public readonly ?string $carrierIp = null,
        public readonly ?string $customerOwnedIp = null,
        public readonly ?string $ipOwnerId = null,
        public readonly ?string $publicDnsName = null,
        public readonly ?string $publicIp = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceNetworkInterfaceAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CARRIER_IP = $m[0];
        self::$SCHEMA_CUSTOMER_OWNED_IP = $m[1];
        self::$SCHEMA_IP_OWNER_ID = $m[2];
        self::$SCHEMA_PUBLIC_DNS_NAME = $m[3];
        self::$SCHEMA_PUBLIC_IP = $m[4];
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
        if (isset($this->carrierIp)) {
            $serializer->serializeString(self::$SCHEMA_CARRIER_IP, $this->carrierIp, 0);
        }
        if (isset($this->customerOwnedIp)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_OWNED_IP, $this->customerOwnedIp, 1);
        }
        if (isset($this->ipOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_IP_OWNER_ID, $this->ipOwnerId, 2);
        }
        if (isset($this->publicDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_DNS_NAME, $this->publicDnsName, 3);
        }
        if (isset($this->publicIp)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP, $this->publicIp, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->carrierIp,
            1 => $this->customerOwnedIp,
            2 => $this->ipOwnerId,
            3 => $this->publicDnsName,
            4 => $this->publicIp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->carrierIp,
            $this->customerOwnedIp,
            $this->ipOwnerId,
            $this->publicDnsName,
            $this->publicIp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
