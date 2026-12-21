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
 * Describes a secondary network ACL.
 */
final class SecondaryNetworkAcl implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetworkAcl';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ACL_ID;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ACL_ARN;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_ADDRESS_TYPE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_TAGS;

    public readonly ?SecondaryNetworkAclAddressType $addressType;
    public readonly ?SecondaryNetworkAclState $state;

    /**
     * @param ?string $secondaryNetworkAclId The ID of the secondary network ACL.
     * @param ?string $secondaryNetworkAclArn The Amazon Resource Name (ARN) of the secondary network ACL.
     * @param ?string $secondaryNetworkId The ID of the secondary network that contains the secondary network ACL.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the secondary network ACL.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the secondary network ACL.
     * @param ?string $availabilityZone The Availability Zone of the secondary network ACL.
     * @param ?SecondaryNetworkAclAddressType $addressType The address family of the secondary network ACL.
     * @param ?SecondaryNetworkAclState $state The state of the secondary network ACL.
     * @param ?string $stateReason The reason for the current state of the secondary network ACL.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $secondaryNetworkAclId = null,
        public readonly ?string $secondaryNetworkAclArn = null,
        public readonly ?string $secondaryNetworkId = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $availabilityZone = null,
        SecondaryNetworkAclAddressType|string|null $addressType = null,
        SecondaryNetworkAclState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?array $tags = null
    ) {
        $this->addressType = $addressType === null || $addressType instanceof SecondaryNetworkAclAddressType ? $addressType : SecondaryNetworkAclAddressType::fromValue($addressType);
        $this->state = $state === null || $state instanceof SecondaryNetworkAclState ? $state : SecondaryNetworkAclState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondaryNetworkAcl();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECONDARY_NETWORK_ACL_ID = $m[0];
        self::$SCHEMA_SECONDARY_NETWORK_ACL_ARN = $m[1];
        self::$SCHEMA_SECONDARY_NETWORK_ID = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[5];
        self::$SCHEMA_ADDRESS_TYPE = $m[6];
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
        if (isset($this->secondaryNetworkAclId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ACL_ID, $this->secondaryNetworkAclId, 0);
        }
        if (isset($this->secondaryNetworkAclArn)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ACL_ARN, $this->secondaryNetworkAclArn, 1);
        }
        if (isset($this->secondaryNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ID, $this->secondaryNetworkId, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 4);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 5);
        }
        if (isset($this->addressType)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_TYPE, $this->addressType->value, 6);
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
            0 => $this->secondaryNetworkAclId,
            1 => $this->secondaryNetworkAclArn,
            2 => $this->secondaryNetworkId,
            3 => $this->ownerId,
            4 => $this->availabilityZoneId,
            5 => $this->availabilityZone,
            6 => $this->addressType,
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
            $this->secondaryNetworkAclId,
            $this->secondaryNetworkAclArn,
            $this->secondaryNetworkId,
            $this->ownerId,
            $this->availabilityZoneId,
            $this->availabilityZone,
            $this->addressType,
            $this->state,
            $this->stateReason,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
