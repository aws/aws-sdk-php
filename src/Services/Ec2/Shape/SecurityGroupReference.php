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
 * Describes a VPC with a security group that references your security group.
 */
final class SecurityGroupReference implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecurityGroupReference';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_REFERENCING_VPC_ID;
    private static Schema $SCHEMA_VPC_PEERING_CONNECTION_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;

    /**
     * @param ?string $groupId The ID of your security group.
     * @param ?string $referencingVpcId The ID of the VPC with the referencing security group.
     * @param ?string $vpcPeeringConnectionId The ID of the VPC peering connection (if applicable). For more information
     *        about security group referencing for peering connections, see Update your security groups to reference peer
     * security
     *        groups in the VPC Peering Guide.
     * @param ?string $transitGatewayId The ID of the transit gateway (if applicable).
     */
    public function __construct(
        public readonly ?string $groupId = null,
        public readonly ?string $referencingVpcId = null,
        public readonly ?string $vpcPeeringConnectionId = null,
        public readonly ?string $transitGatewayId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::securityGroupReference();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_ID = $m[0];
        self::$SCHEMA_REFERENCING_VPC_ID = $m[1];
        self::$SCHEMA_VPC_PEERING_CONNECTION_ID = $m[2];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[3];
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
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 0);
        }
        if (isset($this->referencingVpcId)) {
            $serializer->serializeString(self::$SCHEMA_REFERENCING_VPC_ID, $this->referencingVpcId, 1);
        }
        if (isset($this->vpcPeeringConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING_CONNECTION_ID, $this->vpcPeeringConnectionId, 2);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupId,
            1 => $this->referencingVpcId,
            2 => $this->vpcPeeringConnectionId,
            3 => $this->transitGatewayId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupId,
            $this->referencingVpcId,
            $this->vpcPeeringConnectionId,
            $this->transitGatewayId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
