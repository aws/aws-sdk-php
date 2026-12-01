<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\SubnetIpv6CidrBlockAssociation;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DisassociateSubnetCidrBlockResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisassociateSubnetCidrBlockResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION;
    private static Schema $SCHEMA_SUBNET_ID;

    /**
     * @param ?SubnetIpv6CidrBlockAssociation $ipv6CidrBlockAssociation Information about the IPv6 CIDR block association.
     * @param ?string $subnetId The ID of the subnet.
     */
    public function __construct(
        public readonly ?SubnetIpv6CidrBlockAssociation $ipv6CidrBlockAssociation = null,
        public readonly ?string $subnetId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disassociateSubnetCidrBlockResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION = $m[0];
        self::$SCHEMA_SUBNET_ID = $m[1];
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
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipv6CidrBlockAssociation,
            1 => $this->subnetId,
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
            $this->subnetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
