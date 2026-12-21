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
 * Describes an association between a secondary network ACL and a secondary subnet.
 */
final class SecondaryNetworkAclAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetworkAclAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ACL_ASSOCIATION_ID;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ACL_ASSOCIATION_ARN;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ACL_ID;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_TAGS;

    public readonly ?SecondaryNetworkAclAssociationState $state;

    /**
     * @param ?string $secondaryNetworkAclAssociationId The ID of the association.
     * @param ?string $secondaryNetworkAclAssociationArn The Amazon Resource Name (ARN) of the association.
     * @param ?string $secondaryNetworkAclId The ID of the secondary network ACL.
     * @param ?string $secondarySubnetId The ID of the secondary subnet.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the association.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the association.
     * @param ?string $availabilityZone The Availability Zone of the association.
     * @param ?SecondaryNetworkAclAssociationState $state The state of the association.
     * @param ?string $stateReason The reason for the current state of the association.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $secondaryNetworkAclAssociationId = null,
        public readonly ?string $secondaryNetworkAclAssociationArn = null,
        public readonly ?string $secondaryNetworkAclId = null,
        public readonly ?string $secondarySubnetId = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $availabilityZone = null,
        SecondaryNetworkAclAssociationState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof SecondaryNetworkAclAssociationState ? $state : SecondaryNetworkAclAssociationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondaryNetworkAclAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECONDARY_NETWORK_ACL_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_SECONDARY_NETWORK_ACL_ASSOCIATION_ARN = $m[1];
        self::$SCHEMA_SECONDARY_NETWORK_ACL_ID = $m[2];
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[6];
        self::$SCHEMA_STATE = $m[7];
        self::$SCHEMA_STATE_REASON = $m[8];
        self::$SCHEMA_TAGS = $m[9];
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
        if (isset($this->secondaryNetworkAclAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ACL_ASSOCIATION_ID, $this->secondaryNetworkAclAssociationId, 0);
        }
        if (isset($this->secondaryNetworkAclAssociationArn)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ACL_ASSOCIATION_ARN, $this->secondaryNetworkAclAssociationArn, 1);
        }
        if (isset($this->secondaryNetworkAclId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ACL_ID, $this->secondaryNetworkAclId, 2);
        }
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 3);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 4);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 5);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 6);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 7);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 8);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->secondaryNetworkAclAssociationId,
            1 => $this->secondaryNetworkAclAssociationArn,
            2 => $this->secondaryNetworkAclId,
            3 => $this->secondarySubnetId,
            4 => $this->ownerId,
            5 => $this->availabilityZoneId,
            6 => $this->availabilityZone,
            7 => $this->state,
            8 => $this->stateReason,
            9 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->secondaryNetworkAclAssociationId,
            $this->secondaryNetworkAclAssociationArn,
            $this->secondaryNetworkAclId,
            $this->secondarySubnetId,
            $this->ownerId,
            $this->availabilityZoneId,
            $this->availabilityZone,
            $this->state,
            $this->stateReason,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
