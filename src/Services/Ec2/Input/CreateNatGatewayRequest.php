<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AvailabilityMode;
use Aws\Services\Ec2\Shape\ConnectivityType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateNatGatewayRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateNatGatewayRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_MODE;
    private static Schema $SCHEMA_ALLOCATION_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ADDRESSES;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CONNECTIVITY_TYPE;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_SECONDARY_ALLOCATION_IDS;
    private static Schema $SCHEMA_SECONDARY_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT;

    public readonly ?AvailabilityMode $availabilityMode;
    public readonly ?ConnectivityType $connectivityType;

    /**
     * @param ?AvailabilityMode $availabilityMode Specifies whether to create a zonal (single-AZ) or regional (multi-AZ) NAT
     *        gateway. Defaults to zonal. A zonal NAT gateway is a NAT Gateway that provides redundancy and scalability
     * within a
     *        single availability zone. A regional NAT gateway is a single NAT Gateway that works across multiple
     * availability
     *        zones (AZs) in your VPC, providing redundancy, scalability and availability across all the AZs in a Region.
     * For more
     *        information, see Regional NAT gateways for automatic multi-AZ expansion in the Amazon VPC User Guide.
     * @param ?string $allocationId [Public NAT gateways only] The allocation ID of an Elastic IP address to associate with
     *        the NAT gateway. You cannot specify an Elastic IP address with a private NAT gateway. If the Elastic IP
     * address is
     *        associated with another resource, you must first disassociate it.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency. Constraint: Maximum 64 ASCII characters.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $subnetId The ID of the subnet in which to create the NAT gateway.
     * @param ?string $vpcId The ID of the VPC where you want to create a regional NAT gateway.
     * @param list<\Aws\Services\Ec2\Shape\AvailabilityZoneAddress>|null $availabilityZoneAddresses
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?ConnectivityType $connectivityType Indicates whether the NAT gateway supports public or private connectivity.
     *        The default is public connectivity.
     * @param ?string $privateIpAddress The private IPv4 address to assign to the NAT gateway. If you don't provide an
     *        address, a private IPv4 address will be automatically assigned.
     * @param list<string>|null $secondaryAllocationIds
     * @param list<string>|null $secondaryPrivateIpAddresses
     * @param ?int $secondaryPrivateIpAddressCount [Private NAT gateway only] The number of secondary private IPv4 addresses
     *        you want to assign to the NAT gateway. For more information about secondary addresses, see Create a NAT
     * gateway in
     *        the Amazon VPC User Guide.
     */
    public function __construct(
        AvailabilityMode|string|null $availabilityMode = null,
        public readonly ?string $allocationId = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $vpcId = null,
        public readonly ?array $availabilityZoneAddresses = null,
        public readonly ?array $tagSpecifications = null,
        ConnectivityType|string|null $connectivityType = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?array $secondaryAllocationIds = null,
        public readonly ?array $secondaryPrivateIpAddresses = null,
        public readonly ?int $secondaryPrivateIpAddressCount = null
    ) {
        $this->availabilityMode = $availabilityMode === null || $availabilityMode instanceof AvailabilityMode ? $availabilityMode : AvailabilityMode::fromValue($availabilityMode);
        $this->connectivityType = $connectivityType === null || $connectivityType instanceof ConnectivityType ? $connectivityType : ConnectivityType::fromValue($connectivityType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createNatGatewayRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_MODE = $m[0];
        self::$SCHEMA_ALLOCATION_ID = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_SUBNET_ID = $m[4];
        self::$SCHEMA_VPC_ID = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE_ADDRESSES = $m[6];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[7];
        self::$SCHEMA_CONNECTIVITY_TYPE = $m[8];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[9];
        self::$SCHEMA_SECONDARY_ALLOCATION_IDS = $m[10];
        self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESSES = $m[11];
        self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT = $m[12];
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
        if (isset($this->availabilityMode)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_MODE, $this->availabilityMode->value, 0);
        }
        if (isset($this->allocationId)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_ID, $this->allocationId, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 4);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 5);
        }
        if (isset($this->availabilityZoneAddresses)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONE_ADDRESSES, $this->availabilityZoneAddresses, 6);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 7);
        }
        if (isset($this->connectivityType)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTIVITY_TYPE, $this->connectivityType->value, 8);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 9);
        }
        if (isset($this->secondaryAllocationIds)) {
            $serializer->serializeList(self::$SCHEMA_SECONDARY_ALLOCATION_IDS, $this->secondaryAllocationIds, 10);
        }
        if (isset($this->secondaryPrivateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESSES, $this->secondaryPrivateIpAddresses, 11);
        }
        if (isset($this->secondaryPrivateIpAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT, $this->secondaryPrivateIpAddressCount, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityMode,
            1 => $this->allocationId,
            2 => $this->clientToken,
            3 => $this->dryRun,
            4 => $this->subnetId,
            5 => $this->vpcId,
            6 => $this->availabilityZoneAddresses,
            7 => $this->tagSpecifications,
            8 => $this->connectivityType,
            9 => $this->privateIpAddress,
            10 => $this->secondaryAllocationIds,
            11 => $this->secondaryPrivateIpAddresses,
            12 => $this->secondaryPrivateIpAddressCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityMode,
            $this->allocationId,
            $this->clientToken,
            $this->dryRun,
            $this->subnetId,
            $this->vpcId,
            $this->availabilityZoneAddresses,
            $this->tagSpecifications,
            $this->connectivityType,
            $this->privateIpAddress,
            $this->secondaryAllocationIds,
            $this->secondaryPrivateIpAddresses,
            $this->secondaryPrivateIpAddressCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
