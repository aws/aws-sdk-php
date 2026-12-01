<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VpcCidrBlockAssociation;
use Aws\Services\Ec2\Shape\VpcIpv6CidrBlockAssociation;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DisassociateVpcCidrBlockResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisassociateVpcCidrBlockResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION;
    private static Schema $SCHEMA_CIDR_BLOCK_ASSOCIATION;
    private static Schema $SCHEMA_VPC_ID;

    /**
     * @param ?VpcIpv6CidrBlockAssociation $ipv6CidrBlockAssociation Information about the IPv6 CIDR block association.
     * @param ?VpcCidrBlockAssociation $cidrBlockAssociation Information about the IPv4 CIDR block association.
     * @param ?string $vpcId The ID of the VPC.
     */
    public function __construct(
        public readonly ?VpcIpv6CidrBlockAssociation $ipv6CidrBlockAssociation = null,
        public readonly ?VpcCidrBlockAssociation $cidrBlockAssociation = null,
        public readonly ?string $vpcId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disassociateVpcCidrBlockResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION = $m[0];
        self::$SCHEMA_CIDR_BLOCK_ASSOCIATION = $m[1];
        self::$SCHEMA_VPC_ID = $m[2];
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
        if (isset($this->ipv6CidrBlockAssociation)) {
            $serializer->serializeStruct(self::$SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION, $this->ipv6CidrBlockAssociation, 0);
        }
        if (isset($this->cidrBlockAssociation)) {
            $serializer->serializeStruct(self::$SCHEMA_CIDR_BLOCK_ASSOCIATION, $this->cidrBlockAssociation, 1);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipv6CidrBlockAssociation,
            1 => $this->cidrBlockAssociation,
            2 => $this->vpcId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipv6CidrBlockAssociation,
            $this->cidrBlockAssociation,
            $this->vpcId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
