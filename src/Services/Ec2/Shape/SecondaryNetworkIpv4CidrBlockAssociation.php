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
 * Describes an IPv4 CIDR block associated with a secondary network.
 */
final class SecondaryNetworkIpv4CidrBlockAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetworkIpv4CidrBlockAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATION_ID;
    private static Schema $SCHEMA_CIDR_BLOCK;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;

    public readonly ?SecondaryNetworkCidrBlockAssociationState $state;

    /**
     * @param ?string $associationId The association ID for the IPv4 CIDR block.
     * @param ?string $cidrBlock The IPv4 CIDR block.
     * @param ?SecondaryNetworkCidrBlockAssociationState $state The state of the CIDR block association.
     * @param ?string $stateReason The reason for the current state of the CIDR block association.
     */
    public function __construct(
        public readonly ?string $associationId = null,
        public readonly ?string $cidrBlock = null,
        SecondaryNetworkCidrBlockAssociationState|string|null $state = null,
        public readonly ?string $stateReason = null
    ) {
        $this->state = $state === null || $state instanceof SecondaryNetworkCidrBlockAssociationState ? $state : SecondaryNetworkCidrBlockAssociationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondaryNetworkIpv4CidrBlockAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_CIDR_BLOCK = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_STATE_REASON = $m[3];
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
        if (isset($this->associationId)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_ID, $this->associationId, 0);
        }
        if (isset($this->cidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_BLOCK, $this->cidrBlock, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->associationId,
            1 => $this->cidrBlock,
            2 => $this->state,
            3 => $this->stateReason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->associationId,
            $this->cidrBlock,
            $this->state,
            $this->stateReason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
