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
 * Describes a virtual private gateway.
 */
final class VpnGateway implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpnGateway';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AMAZON_SIDE_ASN;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VPN_GATEWAY_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_VPC_ATTACHMENTS;

    public readonly ?VpnState $state;
    public readonly ?GatewayType $type;

    /**
     * @param ?int $amazonSideAsn The private Autonomous System Number (ASN) for the Amazon side of a BGP session.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $vpnGatewayId The ID of the virtual private gateway.
     * @param ?VpnState $state The current state of the virtual private gateway.
     * @param ?GatewayType $type The type of VPN connection the virtual private gateway supports.
     * @param ?string $availabilityZone The Availability Zone where the virtual private gateway was created, if applicable.
     *        This field may be empty or not returned.
     * @param list<\Aws\Services\Ec2\Shape\VpcAttachment>|null $vpcAttachments
     */
    public function __construct(
        public readonly ?int $amazonSideAsn = null,
        public readonly ?array $tags = null,
        public readonly ?string $vpnGatewayId = null,
        VpnState|string|null $state = null,
        GatewayType|string|null $type = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?array $vpcAttachments = null
    ) {
        $this->state = $state === null || $state instanceof VpnState ? $state : VpnState::fromValue($state);
        $this->type = $type === null || $type instanceof GatewayType ? $type : GatewayType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpnGateway();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AMAZON_SIDE_ASN = $m[0];
        self::$SCHEMA_TAGS = $m[1];
        self::$SCHEMA_VPN_GATEWAY_ID = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_TYPE = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[5];
        self::$SCHEMA_VPC_ATTACHMENTS = $m[6];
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
        if (isset($this->amazonSideAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_AMAZON_SIDE_ASN, $this->amazonSideAsn, 0);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 1);
        }
        if (isset($this->vpnGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_GATEWAY_ID, $this->vpnGatewayId, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 4);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 5);
        }
        if (isset($this->vpcAttachments)) {
            $serializer->serializeList(self::$SCHEMA_VPC_ATTACHMENTS, $this->vpcAttachments, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->amazonSideAsn,
            1 => $this->tags,
            2 => $this->vpnGatewayId,
            3 => $this->state,
            4 => $this->type,
            5 => $this->availabilityZone,
            6 => $this->vpcAttachments,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->amazonSideAsn,
            $this->tags,
            $this->vpnGatewayId,
            $this->state,
            $this->type,
            $this->availabilityZone,
            $this->vpcAttachments
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
