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
 * Information about a customer-owned IP address range.
 */
final class CoipCidr implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CoipCidr';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_COIP_POOL_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID;

    /**
     * @param ?string $cidr An address range in a customer-owned IP address space.
     * @param ?string $coipPoolId The ID of the address pool.
     * @param ?string $localGatewayRouteTableId The ID of the local gateway route table.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?string $coipPoolId = null,
        public readonly ?string $localGatewayRouteTableId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::coipCidr();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_COIP_POOL_ID = $m[1];
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID = $m[2];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 0);
        }
        if (isset($this->coipPoolId)) {
            $serializer->serializeString(self::$SCHEMA_COIP_POOL_ID, $this->coipPoolId, 1);
        }
        if (isset($this->localGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID, $this->localGatewayRouteTableId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->coipPoolId,
            2 => $this->localGatewayRouteTableId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidr,
            $this->coipPoolId,
            $this->localGatewayRouteTableId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
