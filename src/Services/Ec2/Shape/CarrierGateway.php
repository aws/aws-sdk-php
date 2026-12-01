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
 * Describes a carrier gateway.
 */
final class CarrierGateway implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CarrierGateway';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CARRIER_GATEWAY_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_TAGS;

    public readonly ?CarrierGatewayState $state;

    /**
     * @param ?string $carrierGatewayId The ID of the carrier gateway.
     * @param ?string $vpcId The ID of the VPC associated with the carrier gateway.
     * @param ?CarrierGatewayState $state The state of the carrier gateway.
     * @param ?string $ownerId The Amazon Web Services account ID of the owner of the carrier gateway.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $carrierGatewayId = null,
        public readonly ?string $vpcId = null,
        CarrierGatewayState|string|null $state = null,
        public readonly ?string $ownerId = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof CarrierGatewayState ? $state : CarrierGatewayState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::carrierGateway();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CARRIER_GATEWAY_ID = $m[0];
        self::$SCHEMA_VPC_ID = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_TAGS = $m[4];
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
        if (isset($this->carrierGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_CARRIER_GATEWAY_ID, $this->carrierGatewayId, 0);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->carrierGatewayId,
            1 => $this->vpcId,
            2 => $this->state,
            3 => $this->ownerId,
            4 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->carrierGatewayId,
            $this->vpcId,
            $this->state,
            $this->ownerId,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
