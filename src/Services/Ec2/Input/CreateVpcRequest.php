<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\Tenancy;
use Aws\Services\Ec2\Shape\VpcEncryptionControlConfiguration;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateVpcRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVpcRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_POOL;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV4_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPV4_NETMASK_LENGTH;
    private static Schema $SCHEMA_IPV6_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPV6_NETMASK_LENGTH;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_VPC_ENCRYPTION_CONTROL;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_INSTANCE_TENANCY;
    private static Schema $SCHEMA_AMAZON_PROVIDED_IPV6_CIDR_BLOCK;

    public readonly ?Tenancy $instanceTenancy;

    /**
     * @param ?string $cidrBlock The IPv4 network range for the VPC, in CIDR notation. For example, 10.0.0.0/16. We modify
     *        the specified CIDR block to its canonical form; for example, if you specify 100.68.0.18/18, we modify it to
     *        100.68.0.0/18.
     * @param ?string $ipv6Pool The ID of an IPv6 address pool from which to allocate the IPv6 CIDR block.
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block from the IPv6 address pool. You must also specify Ipv6Pool in the
     *        request. To let Amazon choose the IPv6 CIDR block for you, omit this parameter.
     * @param ?string $ipv4IpamPoolId The ID of an IPv4 IPAM pool you want to use for allocating this VPC's CIDR. For more
     *        information, see What is IPAM? in the Amazon VPC IPAM User Guide.
     * @param ?int $ipv4NetmaskLength The netmask length of the IPv4 CIDR you want to allocate to this VPC from an Amazon
     *        VPC IP Address Manager (IPAM) pool. For more information about IPAM, see What is IPAM? in the Amazon VPC IPAM
     * User
     *        Guide.
     * @param ?string $ipv6IpamPoolId The ID of an IPv6 IPAM pool which will be used to allocate this VPC an IPv6 CIDR. IPAM
     *        is a VPC feature that you can use to automate your IP address management workflows including assigning,
     * tracking,
     *        troubleshooting, and auditing IP addresses across Amazon Web Services Regions and accounts throughout your
     * Amazon Web
     *        Services Organization. For more information, see What is IPAM? in the Amazon VPC IPAM User Guide.
     * @param ?int $ipv6NetmaskLength The netmask length of the IPv6 CIDR you want to allocate to this VPC from an Amazon
     *        VPC IP Address Manager (IPAM) pool. For more information about IPAM, see What is IPAM? in the Amazon VPC IPAM
     * User
     *        Guide.
     * @param ?string $ipv6CidrBlockNetworkBorderGroup The name of the location from which we advertise the IPV6 CIDR block.
     *        Use this parameter to limit the address to this location. You must set AmazonProvidedIpv6CidrBlock to true to
     * use
     *        this parameter.
     * @param ?VpcEncryptionControlConfiguration $vpcEncryptionControl Specifies the encryption control configuration to
     *        apply to the VPC during creation. VPC Encryption Control enables you to enforce encryption for all data in
     * transit
     *        within and between VPCs to meet compliance requirements. For more information, see Enforce VPC encryption in
     * transit
     *        in the Amazon VPC User Guide.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?Tenancy $instanceTenancy The tenancy options for instances launched into the VPC. For default, instances are
     *        launched with shared tenancy by default. You can launch instances with any tenancy into a shared tenancy VPC.
     * For
     *        dedicated, instances are launched as dedicated tenancy instances by default. You can only launch instances
     * with a
     *        tenancy of dedicated or host into a dedicated tenancy VPC. Important: The host value cannot be used with this
     *        parameter. Use the default or dedicated values only. Default: default
     * @param ?bool $amazonProvidedIpv6CidrBlock Requests an Amazon-provided IPv6 CIDR block with a /56 prefix length for
     *        the VPC. You cannot specify the range of IP addresses, or the size of the CIDR block.
     */
    public function __construct(
        public readonly ?string $cidrBlock = null,
        public readonly ?string $ipv6Pool = null,
        public readonly ?string $ipv6CidrBlock = null,
        public readonly ?string $ipv4IpamPoolId = null,
        public readonly ?int $ipv4NetmaskLength = null,
        public readonly ?string $ipv6IpamPoolId = null,
        public readonly ?int $ipv6NetmaskLength = null,
        public readonly ?string $ipv6CidrBlockNetworkBorderGroup = null,
        public readonly ?VpcEncryptionControlConfiguration $vpcEncryptionControl = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null,
        Tenancy|string|null $instanceTenancy = null,
        public readonly ?bool $amazonProvidedIpv6CidrBlock = null
    ) {
        $this->instanceTenancy = $instanceTenancy === null || $instanceTenancy instanceof Tenancy ? $instanceTenancy : Tenancy::fromValue($instanceTenancy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVpcRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR_BLOCK = $m[0];
        self::$SCHEMA_IPV6_POOL = $m[1];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[2];
        self::$SCHEMA_IPV4_IPAM_POOL_ID = $m[3];
        self::$SCHEMA_IPV4_NETMASK_LENGTH = $m[4];
        self::$SCHEMA_IPV6_IPAM_POOL_ID = $m[5];
        self::$SCHEMA_IPV6_NETMASK_LENGTH = $m[6];
        self::$SCHEMA_IPV6_CIDR_BLOCK_NETWORK_BORDER_GROUP = $m[7];
        self::$SCHEMA_VPC_ENCRYPTION_CONTROL = $m[8];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[9];
        self::$SCHEMA_DRY_RUN = $m[10];
        self::$SCHEMA_INSTANCE_TENANCY = $m[11];
        self::$SCHEMA_AMAZON_PROVIDED_IPV6_CIDR_BLOCK = $m[12];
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
        if (isset($this->cidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_BLOCK, $this->cidrBlock, 0);
        }
        if (isset($this->ipv6Pool)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_POOL, $this->ipv6Pool, 1);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 2);
        }
        if (isset($this->ipv4IpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_IPAM_POOL_ID, $this->ipv4IpamPoolId, 3);
        }
        if (isset($this->ipv4NetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV4_NETMASK_LENGTH, $this->ipv4NetmaskLength, 4);
        }
        if (isset($this->ipv6IpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_IPAM_POOL_ID, $this->ipv6IpamPoolId, 5);
        }
        if (isset($this->ipv6NetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_NETMASK_LENGTH, $this->ipv6NetmaskLength, 6);
        }
        if (isset($this->ipv6CidrBlockNetworkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK_NETWORK_BORDER_GROUP, $this->ipv6CidrBlockNetworkBorderGroup, 7);
        }
        if (isset($this->vpcEncryptionControl)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_ENCRYPTION_CONTROL, $this->vpcEncryptionControl, 8);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 9);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 10);
        }
        if (isset($this->instanceTenancy)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TENANCY, $this->instanceTenancy->value, 11);
        }
        if (isset($this->amazonProvidedIpv6CidrBlock)) {
            $serializer->serializeBoolean(self::$SCHEMA_AMAZON_PROVIDED_IPV6_CIDR_BLOCK, $this->amazonProvidedIpv6CidrBlock, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidrBlock,
            1 => $this->ipv6Pool,
            2 => $this->ipv6CidrBlock,
            3 => $this->ipv4IpamPoolId,
            4 => $this->ipv4NetmaskLength,
            5 => $this->ipv6IpamPoolId,
            6 => $this->ipv6NetmaskLength,
            7 => $this->ipv6CidrBlockNetworkBorderGroup,
            8 => $this->vpcEncryptionControl,
            9 => $this->tagSpecifications,
            10 => $this->dryRun,
            11 => $this->instanceTenancy,
            12 => $this->amazonProvidedIpv6CidrBlock,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidrBlock,
            $this->ipv6Pool,
            $this->ipv6CidrBlock,
            $this->ipv4IpamPoolId,
            $this->ipv4NetmaskLength,
            $this->ipv6IpamPoolId,
            $this->ipv6NetmaskLength,
            $this->ipv6CidrBlockNetworkBorderGroup,
            $this->vpcEncryptionControl,
            $this->tagSpecifications,
            $this->dryRun,
            $this->instanceTenancy,
            $this->amazonProvidedIpv6CidrBlock
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
