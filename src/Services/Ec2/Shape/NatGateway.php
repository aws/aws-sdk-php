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
 * Describes a NAT gateway.
 */
final class NatGateway implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NatGateway';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_DELETE_TIME;
    private static Schema $SCHEMA_FAILURE_CODE;
    private static Schema $SCHEMA_FAILURE_MESSAGE;
    private static Schema $SCHEMA_NAT_GATEWAY_ADDRESSES;
    private static Schema $SCHEMA_NAT_GATEWAY_ID;
    private static Schema $SCHEMA_PROVISIONED_BANDWIDTH;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_CONNECTIVITY_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_MODE;
    private static Schema $SCHEMA_AUTO_SCALING_IPS;
    private static Schema $SCHEMA_AUTO_PROVISION_ZONES;
    private static Schema $SCHEMA_ATTACHED_APPLIANCES;
    private static Schema $SCHEMA_ROUTE_TABLE_ID;

    public readonly ?NatGatewayState $state;
    public readonly ?ConnectivityType $connectivityType;
    public readonly ?AvailabilityMode $availabilityMode;
    public readonly ?AutoScalingIpsState $autoScalingIps;
    public readonly ?AutoProvisionZonesState $autoProvisionZones;

    /**
     * @param ?float $createTime The date and time the NAT gateway was created.
     * @param ?float $deleteTime The date and time the NAT gateway was deleted, if applicable.
     * @param ?string $failureCode If the NAT gateway could not be created, specifies the error code for the failure.
     *        (InsufficientFreeAddressesInSubnet | Gateway.NotAttached | InvalidAllocationID.NotFound |
     * Resource.AlreadyAssociated
     *        | InternalError | InvalidSubnetID.NotFound)
     * @param ?string $failureMessage If the NAT gateway could not be created, specifies the error message for the failure,
     *        that corresponds to the error code. For InsufficientFreeAddressesInSubnet: "Subnet has insufficient free
     * addresses to
     *        create this NAT gateway" For Gateway.NotAttached: "Network vpc-xxxxxxxx has no Internet gateway attached" For
     *        InvalidAllocationID.NotFound: "Elastic IP address eipalloc-xxxxxxxx could not be associated with this NAT
     * gateway"
     *        For Resource.AlreadyAssociated: "Elastic IP address eipalloc-xxxxxxxx is already associated" For
     * InternalError:
     *        "Network interface eni-xxxxxxxx, created and used internally by this NAT gateway is in an invalid state.
     * Please try
     *        again." For InvalidSubnetID.NotFound: "The specified subnet subnet-xxxxxxxx does not exist or could not be
     * found."
     * @param list<\Aws\Services\Ec2\Shape\NatGatewayAddress>|null $natGatewayAddresses
     * @param ?string $natGatewayId The ID of the NAT gateway.
     * @param ?ProvisionedBandwidth $provisionedBandwidth Reserved. If you need to sustain traffic greater than the
     *        documented limits, contact Amazon Web Services Support.
     * @param ?NatGatewayState $state The state of the NAT gateway. pending: The NAT gateway is being created and is not
     *        ready to process traffic. failed: The NAT gateway could not be created. Check the failureCode and
     * failureMessage
     *        fields for the reason. available: The NAT gateway is able to process traffic. This status remains until you
     * delete
     *        the NAT gateway, and does not indicate the health of the NAT gateway. deleting: The NAT gateway is in the
     * process of
     *        being terminated and may still be processing traffic. deleted: The NAT gateway has been terminated and is no
     * longer
     *        processing traffic.
     * @param ?string $subnetId The ID of the subnet in which the NAT gateway is located.
     * @param ?string $vpcId The ID of the VPC in which the NAT gateway is located.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?ConnectivityType $connectivityType Indicates whether the NAT gateway supports public or private connectivity.
     * @param ?AvailabilityMode $availabilityMode Indicates whether this is a zonal (single-AZ) or regional (multi-AZ) NAT
     *        gateway. A zonal NAT gateway is a NAT Gateway that provides redundancy and scalability within a single
     * availability
     *        zone. A regional NAT gateway is a single NAT Gateway that works across multiple availability zones (AZs) in
     * your VPC,
     *        providing redundancy, scalability and availability across all the AZs in a Region. For more information, see
     * Regional
     *        NAT gateways for automatic multi-AZ expansion in the Amazon VPC User Guide.
     * @param ?AutoScalingIpsState $autoScalingIps For regional NAT gateways only: Indicates whether Amazon Web Services
     *        automatically allocates additional Elastic IP addresses (EIPs) in an AZ when the NAT gateway needs more ports
     * due to
     *        increased concurrent connections to a single destination from that AZ. For more information, see Regional NAT
     *        gateways for automatic multi-AZ expansion in the Amazon VPC User Guide.
     * @param ?AutoProvisionZonesState $autoProvisionZones For regional NAT gateways only: Indicates whether Amazon Web
     *        Services automatically manages AZ coverage. When enabled, the NAT gateway associates EIPs in all AZs where
     * your VPC
     *        has subnets to handle outbound NAT traffic, expands to new AZs when you create subnets there, and retracts
     * from AZs
     *        where you've removed all subnets. When disabled, you must manually manage which AZs the NAT gateway supports
     * and
     *        their corresponding EIPs. A regional NAT gateway is a single NAT Gateway that works across multiple
     * availability
     *        zones (AZs) in your VPC, providing redundancy, scalability and availability across all the AZs in a Region.
     * For more
     *        information, see Regional NAT gateways for automatic multi-AZ expansion in the Amazon VPC User Guide.
     * @param list<\Aws\Services\Ec2\Shape\NatGatewayAttachedAppliance>|null $attachedAppliances
     * @param ?string $routeTableId For regional NAT gateways only, this is the ID of the NAT gateway.
     */
    public function __construct(
        public readonly ?float $createTime = null,
        public readonly ?float $deleteTime = null,
        public readonly ?string $failureCode = null,
        public readonly ?string $failureMessage = null,
        public readonly ?array $natGatewayAddresses = null,
        public readonly ?string $natGatewayId = null,
        public readonly ?ProvisionedBandwidth $provisionedBandwidth = null,
        NatGatewayState|string|null $state = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $vpcId = null,
        public readonly ?array $tags = null,
        ConnectivityType|string|null $connectivityType = null,
        AvailabilityMode|string|null $availabilityMode = null,
        AutoScalingIpsState|string|null $autoScalingIps = null,
        AutoProvisionZonesState|string|null $autoProvisionZones = null,
        public readonly ?array $attachedAppliances = null,
        public readonly ?string $routeTableId = null
    ) {
        $this->state = $state === null || $state instanceof NatGatewayState ? $state : NatGatewayState::fromValue($state);
        $this->connectivityType = $connectivityType === null || $connectivityType instanceof ConnectivityType ? $connectivityType : ConnectivityType::fromValue($connectivityType);
        $this->availabilityMode = $availabilityMode === null || $availabilityMode instanceof AvailabilityMode ? $availabilityMode : AvailabilityMode::fromValue($availabilityMode);
        $this->autoScalingIps = $autoScalingIps === null || $autoScalingIps instanceof AutoScalingIpsState ? $autoScalingIps : AutoScalingIpsState::fromValue($autoScalingIps);
        $this->autoProvisionZones = $autoProvisionZones === null || $autoProvisionZones instanceof AutoProvisionZonesState ? $autoProvisionZones : AutoProvisionZonesState::fromValue($autoProvisionZones);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::natGateway();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREATE_TIME = $m[0];
        self::$SCHEMA_DELETE_TIME = $m[1];
        self::$SCHEMA_FAILURE_CODE = $m[2];
        self::$SCHEMA_FAILURE_MESSAGE = $m[3];
        self::$SCHEMA_NAT_GATEWAY_ADDRESSES = $m[4];
        self::$SCHEMA_NAT_GATEWAY_ID = $m[5];
        self::$SCHEMA_PROVISIONED_BANDWIDTH = $m[6];
        self::$SCHEMA_STATE = $m[7];
        self::$SCHEMA_SUBNET_ID = $m[8];
        self::$SCHEMA_VPC_ID = $m[9];
        self::$SCHEMA_TAGS = $m[10];
        self::$SCHEMA_CONNECTIVITY_TYPE = $m[11];
        self::$SCHEMA_AVAILABILITY_MODE = $m[12];
        self::$SCHEMA_AUTO_SCALING_IPS = $m[13];
        self::$SCHEMA_AUTO_PROVISION_ZONES = $m[14];
        self::$SCHEMA_ATTACHED_APPLIANCES = $m[15];
        self::$SCHEMA_ROUTE_TABLE_ID = $m[16];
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
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 0);
        }
        if (isset($this->deleteTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_DELETE_TIME, $this->deleteTime, 1);
        }
        if (isset($this->failureCode)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_CODE, $this->failureCode, 2);
        }
        if (isset($this->failureMessage)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_MESSAGE, $this->failureMessage, 3);
        }
        if (isset($this->natGatewayAddresses)) {
            $serializer->serializeList(self::$SCHEMA_NAT_GATEWAY_ADDRESSES, $this->natGatewayAddresses, 4);
        }
        if (isset($this->natGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_ID, $this->natGatewayId, 5);
        }
        if (isset($this->provisionedBandwidth)) {
            $serializer->serializeStruct(self::$SCHEMA_PROVISIONED_BANDWIDTH, $this->provisionedBandwidth, 6);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 7);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 8);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
        if (isset($this->connectivityType)) {
            $serializer->serializeString(self::$SCHEMA_CONNECTIVITY_TYPE, $this->connectivityType->value, 11);
        }
        if (isset($this->availabilityMode)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_MODE, $this->availabilityMode->value, 12);
        }
        if (isset($this->autoScalingIps)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_SCALING_IPS, $this->autoScalingIps->value, 13);
        }
        if (isset($this->autoProvisionZones)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_PROVISION_ZONES, $this->autoProvisionZones->value, 14);
        }
        if (isset($this->attachedAppliances)) {
            $serializer->serializeList(self::$SCHEMA_ATTACHED_APPLIANCES, $this->attachedAppliances, 15);
        }
        if (isset($this->routeTableId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_TABLE_ID, $this->routeTableId, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->createTime,
            1 => $this->deleteTime,
            2 => $this->failureCode,
            3 => $this->failureMessage,
            4 => $this->natGatewayAddresses,
            5 => $this->natGatewayId,
            6 => $this->provisionedBandwidth,
            7 => $this->state,
            8 => $this->subnetId,
            9 => $this->vpcId,
            10 => $this->tags,
            11 => $this->connectivityType,
            12 => $this->availabilityMode,
            13 => $this->autoScalingIps,
            14 => $this->autoProvisionZones,
            15 => $this->attachedAppliances,
            16 => $this->routeTableId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->createTime,
            $this->deleteTime,
            $this->failureCode,
            $this->failureMessage,
            $this->natGatewayAddresses,
            $this->natGatewayId,
            $this->provisionedBandwidth,
            $this->state,
            $this->subnetId,
            $this->vpcId,
            $this->tags,
            $this->connectivityType,
            $this->availabilityMode,
            $this->autoScalingIps,
            $this->autoProvisionZones,
            $this->attachedAppliances,
            $this->routeTableId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
