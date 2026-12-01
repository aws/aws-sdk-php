<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class UnassignPrivateNatGatewayAddressResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UnassignPrivateNatGatewayAddressResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAT_GATEWAY_ID;
    private static Schema $SCHEMA_NAT_GATEWAY_ADDRESSES;

    /**
     * @param ?string $natGatewayId The ID of the NAT gateway.
     * @param list<\Aws\Services\Ec2\Shape\NatGatewayAddress>|null $natGatewayAddresses
     */
    public function __construct(
        public readonly ?string $natGatewayId = null,
        public readonly ?array $natGatewayAddresses = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::unassignPrivateNatGatewayAddressResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAT_GATEWAY_ID = $m[0];
        self::$SCHEMA_NAT_GATEWAY_ADDRESSES = $m[1];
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
        if (isset($this->natGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_ID, $this->natGatewayId, 0);
        }
        if (isset($this->natGatewayAddresses)) {
            $serializer->serializeList(self::$SCHEMA_NAT_GATEWAY_ADDRESSES, $this->natGatewayAddresses, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->natGatewayId,
            1 => $this->natGatewayAddresses,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->natGatewayId,
            $this->natGatewayAddresses
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
