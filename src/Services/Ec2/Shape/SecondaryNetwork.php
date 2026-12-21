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
 * Describes a secondary network.
 */
final class SecondaryNetwork implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetwork';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ID;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_VLAN_MODE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK_ASSOCIATIONS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_DEFAULT_NATIVE_VLAN;

    public readonly ?SecondaryNetworkType $type;
    public readonly ?SecondaryNetworkVlanMode $vlanMode;
    public readonly ?SecondaryNetworkState $state;

    /**
     * @param ?string $secondaryNetworkId The ID of the secondary network.
     * @param ?string $secondaryNetworkArn The Amazon Resource Name (ARN) of the secondary network.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the secondary network.
     * @param ?SecondaryNetworkType $type The type of the secondary network.
     * @param ?SecondaryNetworkVlanMode $vlanMode The VLAN mode of the secondary network. This value is returned only for
     *        virtual-edge secondary networks.
     * @param ?SecondaryNetworkState $state The state of the secondary network.
     * @param ?string $stateReason The reason for the current state of the secondary network.
     * @param list<\Aws\Services\Ec2\Shape\SecondaryNetworkIpv4CidrBlockAssociation>|null $ipv4CidrBlockAssociations
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $availabilityZone The Availability Zone of the secondary network. This value is returned only for
     *        virtual-edge secondary networks.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the secondary network. This value is returned
     *        only for virtual-edge secondary networks.
     * @param ?int $defaultNativeVlan The default native VLAN ID for the secondary network. This value is returned only for
     *        virtual-edge secondary networks.
     */
    public function __construct(
        public readonly ?string $secondaryNetworkId = null,
        public readonly ?string $secondaryNetworkArn = null,
        public readonly ?string $ownerId = null,
        SecondaryNetworkType|string|null $type = null,
        SecondaryNetworkVlanMode|string|null $vlanMode = null,
        SecondaryNetworkState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?array $ipv4CidrBlockAssociations = null,
        public readonly ?array $tags = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?int $defaultNativeVlan = null
    ) {
        $this->type = $type === null || $type instanceof SecondaryNetworkType ? $type : SecondaryNetworkType::fromValue($type);
        $this->vlanMode = $vlanMode === null || $vlanMode instanceof SecondaryNetworkVlanMode ? $vlanMode : SecondaryNetworkVlanMode::fromValue($vlanMode);
        $this->state = $state === null || $state instanceof SecondaryNetworkState ? $state : SecondaryNetworkState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondaryNetwork();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECONDARY_NETWORK_ID = $m[0];
        self::$SCHEMA_SECONDARY_NETWORK_ARN = $m[1];
        self::$SCHEMA_OWNER_ID = $m[2];
        self::$SCHEMA_TYPE = $m[3];
        self::$SCHEMA_VLAN_MODE = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_STATE_REASON = $m[6];
        self::$SCHEMA_IPV4_CIDR_BLOCK_ASSOCIATIONS = $m[7];
        self::$SCHEMA_TAGS = $m[8];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[9];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[10];
        self::$SCHEMA_DEFAULT_NATIVE_VLAN = $m[11];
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
        if (isset($this->secondaryNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ID, $this->secondaryNetworkId, 0);
        }
        if (isset($this->secondaryNetworkArn)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ARN, $this->secondaryNetworkArn, 1);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 2);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 3);
        }
        if (isset($this->vlanMode)) {
            $serializer->serializeString(self::$SCHEMA_VLAN_MODE, $this->vlanMode->value, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 5);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 6);
        }
        if (isset($this->ipv4CidrBlockAssociations)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_CIDR_BLOCK_ASSOCIATIONS, $this->ipv4CidrBlockAssociations, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 9);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 10);
        }
        if (isset($this->defaultNativeVlan)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_NATIVE_VLAN, $this->defaultNativeVlan, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->secondaryNetworkId,
            1 => $this->secondaryNetworkArn,
            2 => $this->ownerId,
            3 => $this->type,
            4 => $this->vlanMode,
            5 => $this->state,
            6 => $this->stateReason,
            7 => $this->ipv4CidrBlockAssociations,
            8 => $this->tags,
            9 => $this->availabilityZone,
            10 => $this->availabilityZoneId,
            11 => $this->defaultNativeVlan,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->secondaryNetworkId,
            $this->secondaryNetworkArn,
            $this->ownerId,
            $this->type,
            $this->vlanMode,
            $this->state,
            $this->stateReason,
            $this->ipv4CidrBlockAssociations,
            $this->tags,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->defaultNativeVlan
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
