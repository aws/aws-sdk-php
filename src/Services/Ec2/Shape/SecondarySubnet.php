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
 * Describes a secondary subnet.
 */
final class SecondarySubnet implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondarySubnet';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ARN;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ID;
    private static Schema $SCHEMA_SECONDARY_NETWORK_TYPE;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK_ASSOCIATIONS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATIONS;

    public readonly ?SecondaryNetworkType $secondaryNetworkType;
    public readonly ?SecondarySubnetState $state;

    /**
     * @param ?string $secondarySubnetId The ID of the secondary subnet.
     * @param ?string $secondarySubnetArn The Amazon Resource Name (ARN) of the secondary subnet.
     * @param ?string $secondaryNetworkId The ID of the secondary network.
     * @param ?SecondaryNetworkType $secondaryNetworkType The type of the secondary network.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the secondary subnet.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the secondary subnet.
     * @param ?string $availabilityZone The Availability Zone of the secondary subnet.
     * @param list<\Aws\Services\Ec2\Shape\SecondarySubnetIpv4CidrBlockAssociation>|null $ipv4CidrBlockAssociations
     * @param ?SecondarySubnetState $state The state of the secondary subnet.
     * @param ?string $stateReason The reason for the current state of the secondary subnet.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param list<\Aws\Services\Ec2\Shape\SecondarySubnetIpv6CidrBlockAssociation>|null $ipv6CidrBlockAssociations
     */
    public function __construct(
        public readonly ?string $secondarySubnetId = null,
        public readonly ?string $secondarySubnetArn = null,
        public readonly ?string $secondaryNetworkId = null,
        SecondaryNetworkType|string|null $secondaryNetworkType = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?array $ipv4CidrBlockAssociations = null,
        SecondarySubnetState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?array $tags = null,
        public readonly ?array $ipv6CidrBlockAssociations = null
    ) {
        $this->secondaryNetworkType = $secondaryNetworkType === null || $secondaryNetworkType instanceof SecondaryNetworkType ? $secondaryNetworkType : SecondaryNetworkType::fromValue($secondaryNetworkType);
        $this->state = $state === null || $state instanceof SecondarySubnetState ? $state : SecondarySubnetState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondarySubnet();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[0];
        self::$SCHEMA_SECONDARY_SUBNET_ARN = $m[1];
        self::$SCHEMA_SECONDARY_NETWORK_ID = $m[2];
        self::$SCHEMA_SECONDARY_NETWORK_TYPE = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[6];
        self::$SCHEMA_IPV4_CIDR_BLOCK_ASSOCIATIONS = $m[7];
        self::$SCHEMA_STATE = $m[8];
        self::$SCHEMA_STATE_REASON = $m[9];
        self::$SCHEMA_TAGS = $m[10];
        self::$SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATIONS = $m[11];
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
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 0);
        }
        if (isset($this->secondarySubnetArn)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ARN, $this->secondarySubnetArn, 1);
        }
        if (isset($this->secondaryNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ID, $this->secondaryNetworkId, 2);
        }
        if (isset($this->secondaryNetworkType)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_TYPE, $this->secondaryNetworkType->value, 3);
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
        if (isset($this->ipv4CidrBlockAssociations)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_CIDR_BLOCK_ASSOCIATIONS, $this->ipv4CidrBlockAssociations, 7);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 8);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
        if (isset($this->ipv6CidrBlockAssociations)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATIONS, $this->ipv6CidrBlockAssociations, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->secondarySubnetId,
            1 => $this->secondarySubnetArn,
            2 => $this->secondaryNetworkId,
            3 => $this->secondaryNetworkType,
            4 => $this->ownerId,
            5 => $this->availabilityZoneId,
            6 => $this->availabilityZone,
            7 => $this->ipv4CidrBlockAssociations,
            8 => $this->state,
            9 => $this->stateReason,
            10 => $this->tags,
            11 => $this->ipv6CidrBlockAssociations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->secondarySubnetId,
            $this->secondarySubnetArn,
            $this->secondaryNetworkId,
            $this->secondaryNetworkType,
            $this->ownerId,
            $this->availabilityZoneId,
            $this->availabilityZone,
            $this->ipv4CidrBlockAssociations,
            $this->state,
            $this->stateReason,
            $this->tags,
            $this->ipv6CidrBlockAssociations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
