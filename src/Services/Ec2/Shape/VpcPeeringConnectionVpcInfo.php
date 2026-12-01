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
 * Describes a VPC in a VPC peering connection.
 */
final class VpcPeeringConnectionVpcInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcPeeringConnectionVpcInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_SET;
    private static Schema $SCHEMA_CIDR_BLOCK_SET;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_PEERING_OPTIONS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_REGION;

    /**
     * @param ?string $cidrBlock The IPv4 CIDR block for the VPC.
     * @param list<\Aws\Services\Ec2\Shape\Ipv6CidrBlock>|null $ipv6CidrBlockSet
     * @param list<\Aws\Services\Ec2\Shape\CidrBlock>|null $cidrBlockSet
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the VPC.
     * @param ?VpcPeeringConnectionOptionsDescription $peeringOptions Information about the VPC peering connection options
     *        for the accepter or requester VPC.
     * @param ?string $vpcId The ID of the VPC.
     * @param ?string $region The Region in which the VPC is located.
     */
    public function __construct(
        public readonly ?string $cidrBlock = null,
        public readonly ?array $ipv6CidrBlockSet = null,
        public readonly ?array $cidrBlockSet = null,
        public readonly ?string $ownerId = null,
        public readonly ?VpcPeeringConnectionOptionsDescription $peeringOptions = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $region = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcPeeringConnectionVpcInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR_BLOCK = $m[0];
        self::$SCHEMA_IPV6_CIDR_BLOCK_SET = $m[1];
        self::$SCHEMA_CIDR_BLOCK_SET = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_PEERING_OPTIONS = $m[4];
        self::$SCHEMA_VPC_ID = $m[5];
        self::$SCHEMA_REGION = $m[6];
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
        if (isset($this->ipv6CidrBlockSet)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_CIDR_BLOCK_SET, $this->ipv6CidrBlockSet, 1);
        }
        if (isset($this->cidrBlockSet)) {
            $serializer->serializeList(self::$SCHEMA_CIDR_BLOCK_SET, $this->cidrBlockSet, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->peeringOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_PEERING_OPTIONS, $this->peeringOptions, 4);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 5);
        }
        if (isset($this->region)) {
            $serializer->serializeString(self::$SCHEMA_REGION, $this->region, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidrBlock,
            1 => $this->ipv6CidrBlockSet,
            2 => $this->cidrBlockSet,
            3 => $this->ownerId,
            4 => $this->peeringOptions,
            5 => $this->vpcId,
            6 => $this->region,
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
            $this->ipv6CidrBlockSet,
            $this->cidrBlockSet,
            $this->ownerId,
            $this->peeringOptions,
            $this->vpcId,
            $this->region
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
