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
 * Describes the IP addresses and network interface associated with a NAT gateway.
 */
final class NatGatewayAddress implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NatGatewayAddress';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_PRIVATE_IP;
    private static Schema $SCHEMA_PUBLIC_IP;
    private static Schema $SCHEMA_ASSOCIATION_ID;
    private static Schema $SCHEMA_IS_PRIMARY;
    private static Schema $SCHEMA_FAILURE_MESSAGE;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?NatGatewayAddressStatus $status;

    /**
     * @param ?string $allocationId [Public NAT gateway only] The allocation ID of the Elastic IP address that's associated
     *        with the NAT gateway.
     * @param ?string $networkInterfaceId The ID of the network interface associated with the NAT gateway.
     * @param ?string $privateIp The private IP address associated with the NAT gateway.
     * @param ?string $publicIp [Public NAT gateway only] The Elastic IP address associated with the NAT gateway.
     * @param ?string $associationId [Public NAT gateway only] The association ID of the Elastic IP address that's
     *        associated with the NAT gateway.
     * @param ?bool $isPrimary Defines if the IP address is the primary address.
     * @param ?string $failureMessage The address failure message.
     * @param ?NatGatewayAddressStatus $status The address status.
     * @param ?string $availabilityZone The Availability Zone where this Elastic IP address (EIP) is being used to handle
     *        outbound NAT traffic.
     * @param ?string $availabilityZoneId The ID of the Availability Zone where this Elastic IP address (EIP) is being used
     *        to handle outbound NAT traffic. Use this instead of AvailabilityZone for consistent identification of AZs
     * across
     *        Amazon Web Services Regions.
     */
    public function __construct(
        public readonly ?string $allocationId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $privateIp = null,
        public readonly ?string $publicIp = null,
        public readonly ?string $associationId = null,
        public readonly ?bool $isPrimary = null,
        public readonly ?string $failureMessage = null,
        NatGatewayAddressStatus|string|null $status = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->status = $status === null || $status instanceof NatGatewayAddressStatus ? $status : NatGatewayAddressStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::natGatewayAddress();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_ID = $m[0];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[1];
        self::$SCHEMA_PRIVATE_IP = $m[2];
        self::$SCHEMA_PUBLIC_IP = $m[3];
        self::$SCHEMA_ASSOCIATION_ID = $m[4];
        self::$SCHEMA_IS_PRIMARY = $m[5];
        self::$SCHEMA_FAILURE_MESSAGE = $m[6];
        self::$SCHEMA_STATUS = $m[7];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[8];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[9];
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
        if (isset($this->allocationId)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_ID, $this->allocationId, 0);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 1);
        }
        if (isset($this->privateIp)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP, $this->privateIp, 2);
        }
        if (isset($this->publicIp)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP, $this->publicIp, 3);
        }
        if (isset($this->associationId)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_ID, $this->associationId, 4);
        }
        if (isset($this->isPrimary)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_PRIMARY, $this->isPrimary, 5);
        }
        if (isset($this->failureMessage)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_MESSAGE, $this->failureMessage, 6);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 7);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 8);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationId,
            1 => $this->networkInterfaceId,
            2 => $this->privateIp,
            3 => $this->publicIp,
            4 => $this->associationId,
            5 => $this->isPrimary,
            6 => $this->failureMessage,
            7 => $this->status,
            8 => $this->availabilityZone,
            9 => $this->availabilityZoneId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allocationId,
            $this->networkInterfaceId,
            $this->privateIp,
            $this->publicIp,
            $this->associationId,
            $this->isPrimary,
            $this->failureMessage,
            $this->status,
            $this->availabilityZone,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
