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
 * Describes an association between a network ACL and a subnet.
 */
final class NetworkAclAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkAclAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_ACL_ASSOCIATION_ID;
    private static Schema $SCHEMA_NETWORK_ACL_ID;
    private static Schema $SCHEMA_SUBNET_ID;

    /**
     * @param ?string $networkAclAssociationId The ID of the association between a network ACL and a subnet.
     * @param ?string $networkAclId The ID of the network ACL.
     * @param ?string $subnetId The ID of the subnet.
     */
    public function __construct(
        public readonly ?string $networkAclAssociationId = null,
        public readonly ?string $networkAclId = null,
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
        $s = Schemas::networkAclAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_ACL_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_NETWORK_ACL_ID = $m[1];
        self::$SCHEMA_SUBNET_ID = $m[2];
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
        if (isset($this->networkAclAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_ACL_ASSOCIATION_ID, $this->networkAclAssociationId, 0);
        }
        if (isset($this->networkAclId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_ACL_ID, $this->networkAclId, 1);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkAclAssociationId,
            1 => $this->networkAclId,
            2 => $this->subnetId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkAclAssociationId,
            $this->networkAclId,
            $this->subnetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
