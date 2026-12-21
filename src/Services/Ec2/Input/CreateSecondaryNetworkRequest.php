<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\SecondaryNetworkType;
use Aws\Services\Ec2\Shape\SecondaryNetworkVlanMode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateSecondaryNetworkRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateSecondaryNetworkRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_TYPE;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK;
    private static Schema $SCHEMA_VLAN_MODE;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_DEFAULT_NATIVE_VLAN;

    public readonly ?SecondaryNetworkType $networkType;
    public readonly ?SecondaryNetworkVlanMode $vlanMode;

    /**
     * @param ?SecondaryNetworkType $networkType The type of secondary network. To create a virtual edge network, specify
     *        virtual-edge.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $ipv4CidrBlock The IPv4 CIDR block for the secondary network. The allowed size for the CIDR block is
     *        between /28 netmask (16 IP addresses) and /12 netmask (1,048,576 IP addresses). Required for rdma secondary
     * networks,
     *        and not supported for virtual-edge secondary networks.
     * @param ?SecondaryNetworkVlanMode $vlanMode The VLAN mode of the secondary network. Required for virtual-edge
     *        secondary networks, and not supported for rdma secondary networks.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $availabilityZone The Availability Zone or Local Zone where you run the secondary network. You must
     *        specify either AvailabilityZone or AvailabilityZoneId, but not both. Supported only for virtual-edge secondary
     *        networks.
     * @param ?string $availabilityZoneId The ID of the Availability Zone or Local Zone where you run the secondary network.
     *        You must specify either AvailabilityZone or AvailabilityZoneId, but not both. This option is preferred over
     *        AvailabilityZone because it provides a consistent identifier across Amazon Web Services accounts. Supported
     * only for
     *        virtual-edge secondary networks.
     * @param ?int $defaultNativeVlan The default native VLAN ID for the secondary network. Secondary subnets that you
     *        create in the secondary network use this VLAN. Valid values are from 1 to 4094. The default is 1. Supported
     * only for
     *        virtual-edge secondary networks.
     */
    public function __construct(
        SecondaryNetworkType|string|null $networkType = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $ipv4CidrBlock = null,
        SecondaryNetworkVlanMode|string|null $vlanMode = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?int $defaultNativeVlan = null
    ) {
        $this->networkType = $networkType === null || $networkType instanceof SecondaryNetworkType ? $networkType : SecondaryNetworkType::fromValue($networkType);
        $this->vlanMode = $vlanMode === null || $vlanMode instanceof SecondaryNetworkVlanMode ? $vlanMode : SecondaryNetworkVlanMode::fromValue($vlanMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createSecondaryNetworkRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_TYPE = $m[0];
        self::$SCHEMA_CLIENT_TOKEN = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_IPV4_CIDR_BLOCK = $m[3];
        self::$SCHEMA_VLAN_MODE = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[6];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[7];
        self::$SCHEMA_DEFAULT_NATIVE_VLAN = $m[8];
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
        if (isset($this->networkType)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_TYPE, $this->networkType->value, 0);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->ipv4CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_CIDR_BLOCK, $this->ipv4CidrBlock, 3);
        }
        if (isset($this->vlanMode)) {
            $serializer->serializeString(self::$SCHEMA_VLAN_MODE, $this->vlanMode->value, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 6);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 7);
        }
        if (isset($this->defaultNativeVlan)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_NATIVE_VLAN, $this->defaultNativeVlan, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkType,
            1 => $this->clientToken,
            2 => $this->dryRun,
            3 => $this->ipv4CidrBlock,
            4 => $this->vlanMode,
            5 => $this->tagSpecifications,
            6 => $this->availabilityZone,
            7 => $this->availabilityZoneId,
            8 => $this->defaultNativeVlan,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkType,
            $this->clientToken,
            $this->dryRun,
            $this->ipv4CidrBlock,
            $this->vlanMode,
            $this->tagSpecifications,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->defaultNativeVlan
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
