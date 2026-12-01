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
 * Describes a VPC.
 */
final class Vpc implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Vpc';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_INSTANCE_TENANCY;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION_SET;
    private static Schema $SCHEMA_CIDR_BLOCK_ASSOCIATION_SET;
    private static Schema $SCHEMA_IS_DEFAULT;
    private static Schema $SCHEMA_ENCRYPTION_CONTROL;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_BLOCK_PUBLIC_ACCESS_STATES;
    private static Schema $SCHEMA_NETWORK_FIREWALL_ASSOCIATIONS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CIDR_BLOCK;
    private static Schema $SCHEMA_DHCP_OPTIONS_ID;

    public readonly ?Tenancy $instanceTenancy;
    public readonly ?VpcState $state;

    /**
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the VPC.
     * @param ?Tenancy $instanceTenancy The allowed tenancy of instances launched into the VPC.
     * @param list<\Aws\Services\Ec2\Shape\VpcIpv6CidrBlockAssociation>|null $ipv6CidrBlockAssociationSet
     * @param list<\Aws\Services\Ec2\Shape\VpcCidrBlockAssociation>|null $cidrBlockAssociationSet
     * @param ?bool $isDefault Indicates whether the VPC is the default VPC.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?BlockPublicAccessStates $blockPublicAccessStates The state of VPC Block Public Access (BPA).
     * @param list<\Aws\Services\Ec2\Shape\NetworkFirewallAssociation>|null $networkFirewallAssociations
     * @param ?string $vpcId The ID of the VPC.
     * @param ?VpcState $state The current state of the VPC.
     * @param ?string $cidrBlock The primary IPv4 CIDR block for the VPC.
     * @param ?string $dhcpOptionsId The ID of the set of DHCP options you've associated with the VPC.
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        Tenancy|string|null $instanceTenancy = null,
        public readonly ?array $ipv6CidrBlockAssociationSet = null,
        public readonly ?array $cidrBlockAssociationSet = null,
        public readonly ?bool $isDefault = null,
        public readonly ?VpcEncryptionControl $encryptionControl = null,
        public readonly ?array $tags = null,
        public readonly ?BlockPublicAccessStates $blockPublicAccessStates = null,
        public readonly ?array $networkFirewallAssociations = null,
        public readonly ?string $vpcId = null,
        VpcState|string|null $state = null,
        public readonly ?string $cidrBlock = null,
        public readonly ?string $dhcpOptionsId = null
    ) {
        $this->instanceTenancy = $instanceTenancy === null || $instanceTenancy instanceof Tenancy ? $instanceTenancy : Tenancy::fromValue($instanceTenancy);
        $this->state = $state === null || $state instanceof VpcState ? $state : VpcState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpc();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_INSTANCE_TENANCY = $m[1];
        self::$SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION_SET = $m[2];
        self::$SCHEMA_CIDR_BLOCK_ASSOCIATION_SET = $m[3];
        self::$SCHEMA_IS_DEFAULT = $m[4];
        self::$SCHEMA_ENCRYPTION_CONTROL = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_BLOCK_PUBLIC_ACCESS_STATES = $m[7];
        self::$SCHEMA_NETWORK_FIREWALL_ASSOCIATIONS = $m[8];
        self::$SCHEMA_VPC_ID = $m[9];
        self::$SCHEMA_STATE = $m[10];
        self::$SCHEMA_CIDR_BLOCK = $m[11];
        self::$SCHEMA_DHCP_OPTIONS_ID = $m[12];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 0);
        }
        if (isset($this->instanceTenancy)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TENANCY, $this->instanceTenancy->value, 1);
        }
        if (isset($this->ipv6CidrBlockAssociationSet)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION_SET, $this->ipv6CidrBlockAssociationSet, 2);
        }
        if (isset($this->cidrBlockAssociationSet)) {
            $serializer->serializeList(self::$SCHEMA_CIDR_BLOCK_ASSOCIATION_SET, $this->cidrBlockAssociationSet, 3);
        }
        if (isset($this->isDefault)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_DEFAULT, $this->isDefault, 4);
        }
        if (isset($this->encryptionControl)) {
            $serializer->serializeStruct(self::$SCHEMA_ENCRYPTION_CONTROL, $this->encryptionControl, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->blockPublicAccessStates)) {
            $serializer->serializeStruct(self::$SCHEMA_BLOCK_PUBLIC_ACCESS_STATES, $this->blockPublicAccessStates, 7);
        }
        if (isset($this->networkFirewallAssociations)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_FIREWALL_ASSOCIATIONS, $this->networkFirewallAssociations, 8);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 9);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 10);
        }
        if (isset($this->cidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_BLOCK, $this->cidrBlock, 11);
        }
        if (isset($this->dhcpOptionsId)) {
            $serializer->serializeString(self::$SCHEMA_DHCP_OPTIONS_ID, $this->dhcpOptionsId, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->instanceTenancy,
            2 => $this->ipv6CidrBlockAssociationSet,
            3 => $this->cidrBlockAssociationSet,
            4 => $this->isDefault,
            5 => $this->encryptionControl,
            6 => $this->tags,
            7 => $this->blockPublicAccessStates,
            8 => $this->networkFirewallAssociations,
            9 => $this->vpcId,
            10 => $this->state,
            11 => $this->cidrBlock,
            12 => $this->dhcpOptionsId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ownerId,
            $this->instanceTenancy,
            $this->ipv6CidrBlockAssociationSet,
            $this->cidrBlockAssociationSet,
            $this->isDefault,
            $this->encryptionControl,
            $this->tags,
            $this->blockPublicAccessStates,
            $this->networkFirewallAssociations,
            $this->vpcId,
            $this->state,
            $this->cidrBlock,
            $this->dhcpOptionsId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
