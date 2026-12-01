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

final class CreateSubnetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateSubnetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_IPV6_NATIVE;
    private static Schema $SCHEMA_IPV4_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPV4_NETMASK_LENGTH;
    private static Schema $SCHEMA_IPV6_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPV6_NETMASK_LENGTH;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $vpcId The ID of the VPC.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $availabilityZone The Availability Zone or Local Zone for the subnet. Default: Amazon Web Services
     *        selects one for you. If you create more than one subnet in your VPC, we do not necessarily select a different
     * zone
     *        for each subnet. To create a subnet in a Local Zone, set this value to the Local Zone ID, for example
     *        us-west-2-lax-1a. For information about the Regions that support Local Zones, see Available Local Zones. To
     * create a
     *        subnet in an Outpost, set this value to the Availability Zone for the Outpost and specify the Outpost ARN.
     * @param ?string $availabilityZoneId The AZ ID or the Local Zone ID of the subnet.
     * @param ?string $cidrBlock The IPv4 network range for the subnet, in CIDR notation. For example, 10.0.0.0/24. We
     *        modify the specified CIDR block to its canonical form; for example, if you specify 100.68.0.18/18, we modify
     * it to
     *        100.68.0.0/18. This parameter is not supported for an IPv6 only subnet.
     * @param ?string $ipv6CidrBlock The IPv6 network range for the subnet, in CIDR notation. This parameter is required for
     *        an IPv6 only subnet.
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost. If you specify an Outpost ARN, you must
     *        also specify the Availability Zone of the Outpost subnet.
     * @param ?bool $ipv6Native Indicates whether to create an IPv6 only subnet.
     * @param ?string $ipv4IpamPoolId An IPv4 IPAM pool ID for the subnet.
     * @param ?int $ipv4NetmaskLength An IPv4 netmask length for the subnet.
     * @param ?string $ipv6IpamPoolId An IPv6 IPAM pool ID for the subnet.
     * @param ?int $ipv6NetmaskLength An IPv6 netmask length for the subnet.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $vpcId = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $cidrBlock = null,
        public readonly ?string $ipv6CidrBlock = null,
        public readonly ?string $outpostArn = null,
        public readonly ?bool $ipv6Native = null,
        public readonly ?string $ipv4IpamPoolId = null,
        public readonly ?int $ipv4NetmaskLength = null,
        public readonly ?string $ipv6IpamPoolId = null,
        public readonly ?int $ipv6NetmaskLength = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createSubnetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ID = $m[0];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[3];
        self::$SCHEMA_CIDR_BLOCK = $m[4];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[5];
        self::$SCHEMA_OUTPOST_ARN = $m[6];
        self::$SCHEMA_IPV6_NATIVE = $m[7];
        self::$SCHEMA_IPV4_IPAM_POOL_ID = $m[8];
        self::$SCHEMA_IPV4_NETMASK_LENGTH = $m[9];
        self::$SCHEMA_IPV6_IPAM_POOL_ID = $m[10];
        self::$SCHEMA_IPV6_NETMASK_LENGTH = $m[11];
        self::$SCHEMA_DRY_RUN = $m[12];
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
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 0);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 1);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 2);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 3);
        }
        if (isset($this->cidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_BLOCK, $this->cidrBlock, 4);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 5);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 6);
        }
        if (isset($this->ipv6Native)) {
            $serializer->serializeBoolean(self::$SCHEMA_IPV6_NATIVE, $this->ipv6Native, 7);
        }
        if (isset($this->ipv4IpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_IPAM_POOL_ID, $this->ipv4IpamPoolId, 8);
        }
        if (isset($this->ipv4NetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV4_NETMASK_LENGTH, $this->ipv4NetmaskLength, 9);
        }
        if (isset($this->ipv6IpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_IPAM_POOL_ID, $this->ipv6IpamPoolId, 10);
        }
        if (isset($this->ipv6NetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_NETMASK_LENGTH, $this->ipv6NetmaskLength, 11);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcId,
            1 => $this->tagSpecifications,
            2 => $this->availabilityZone,
            3 => $this->availabilityZoneId,
            4 => $this->cidrBlock,
            5 => $this->ipv6CidrBlock,
            6 => $this->outpostArn,
            7 => $this->ipv6Native,
            8 => $this->ipv4IpamPoolId,
            9 => $this->ipv4NetmaskLength,
            10 => $this->ipv6IpamPoolId,
            11 => $this->ipv6NetmaskLength,
            12 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcId,
            $this->tagSpecifications,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->cidrBlock,
            $this->ipv6CidrBlock,
            $this->outpostArn,
            $this->ipv6Native,
            $this->ipv4IpamPoolId,
            $this->ipv4NetmaskLength,
            $this->ipv6IpamPoolId,
            $this->ipv6NetmaskLength,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
