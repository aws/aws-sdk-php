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
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK_ASSOCIATIONS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?SecondaryNetworkType $type;
    public readonly ?SecondaryNetworkState $state;

    /**
     * @param ?string $secondaryNetworkId The ID of the secondary network.
     * @param ?string $secondaryNetworkArn The Amazon Resource Name (ARN) of the secondary network.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the secondary network.
     * @param ?SecondaryNetworkType $type The type of the secondary network.
     * @param ?SecondaryNetworkState $state The state of the secondary network.
     * @param ?string $stateReason The reason for the current state of the secondary network.
     * @param list<\Aws\Services\Ec2\Shape\SecondaryNetworkIpv4CidrBlockAssociation>|null $ipv4CidrBlockAssociations
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $secondaryNetworkId = null,
        public readonly ?string $secondaryNetworkArn = null,
        public readonly ?string $ownerId = null,
        SecondaryNetworkType|string|null $type = null,
        SecondaryNetworkState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?array $ipv4CidrBlockAssociations = null,
        public readonly ?array $tags = null
    ) {
        $this->type = $type === null || $type instanceof SecondaryNetworkType ? $type : SecondaryNetworkType::fromValue($type);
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
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_STATE_REASON = $m[5];
        self::$SCHEMA_IPV4_CIDR_BLOCK_ASSOCIATIONS = $m[6];
        self::$SCHEMA_TAGS = $m[7];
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
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 5);
        }
        if (isset($this->ipv4CidrBlockAssociations)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_CIDR_BLOCK_ASSOCIATIONS, $this->ipv4CidrBlockAssociations, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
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
            4 => $this->state,
            5 => $this->stateReason,
            6 => $this->ipv4CidrBlockAssociations,
            7 => $this->tags,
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
            $this->state,
            $this->stateReason,
            $this->ipv4CidrBlockAssociations,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
