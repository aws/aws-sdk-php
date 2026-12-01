<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AssociateNatGatewayAddressRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociateNatGatewayAddressRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAT_GATEWAY_ID;
    private static Schema $SCHEMA_ALLOCATION_IDS;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    /**
     * @param ?string $natGatewayId The ID of the NAT gateway.
     * @param list<string>|null $allocationIds
     * @param list<string>|null $privateIpAddresses
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $availabilityZone For regional NAT gateways only: The Availability Zone where you want to associate an
     *        Elastic IP address (EIP). The regional NAT gateway uses a separate EIP in each AZ to handle outbound NAT
     * traffic from
     *        that AZ. A regional NAT gateway is a single NAT Gateway that works across multiple availability zones (AZs) in
     * your
     *        VPC, providing redundancy, scalability and availability across all the AZs in a Region.
     * @param ?string $availabilityZoneId For regional NAT gateways only: The ID of the Availability Zone where you want to
     *        associate an Elastic IP address (EIP). The regional NAT gateway uses a separate EIP in each AZ to handle
     * outbound NAT
     *        traffic from that AZ. Use this instead of AvailabilityZone for consistent identification of AZs across Amazon
     * Web
     *        Services Regions. A regional NAT gateway is a single NAT Gateway that works across multiple availability zones
     * (AZs)
     *        in your VPC, providing redundancy, scalability and availability across all the AZs in a Region.
     */
    public function __construct(
        public readonly ?string $natGatewayId = null,
        public readonly ?array $allocationIds = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::associateNatGatewayAddressRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAT_GATEWAY_ID = $m[0];
        self::$SCHEMA_ALLOCATION_IDS = $m[1];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[5];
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
        if (isset($this->natGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_ID, $this->natGatewayId, 0);
        }
        if (isset($this->allocationIds)) {
            $serializer->serializeList(self::$SCHEMA_ALLOCATION_IDS, $this->allocationIds, 1);
        }
        if (isset($this->privateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESSES, $this->privateIpAddresses, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 4);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->natGatewayId,
            1 => $this->allocationIds,
            2 => $this->privateIpAddresses,
            3 => $this->dryRun,
            4 => $this->availabilityZone,
            5 => $this->availabilityZoneId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->natGatewayId,
            $this->allocationIds,
            $this->privateIpAddresses,
            $this->dryRun,
            $this->availabilityZone,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
