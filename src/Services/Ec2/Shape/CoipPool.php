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
 * Describes a customer-owned address pool.
 */
final class CoipPool implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CoipPool';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POOL_ID;
    private static Schema $SCHEMA_POOL_CIDRS;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_POOL_ARN;

    /**
     * @param ?string $poolId The ID of the address pool.
     * @param list<string>|null $poolCidrs
     * @param ?string $localGatewayRouteTableId The ID of the local gateway route table.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $poolArn The ARN of the address pool.
     */
    public function __construct(
        public readonly ?string $poolId = null,
        public readonly ?array $poolCidrs = null,
        public readonly ?string $localGatewayRouteTableId = null,
        public readonly ?array $tags = null,
        public readonly ?string $poolArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::coipPool();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POOL_ID = $m[0];
        self::$SCHEMA_POOL_CIDRS = $m[1];
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID = $m[2];
        self::$SCHEMA_TAGS = $m[3];
        self::$SCHEMA_POOL_ARN = $m[4];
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
        if (isset($this->poolId)) {
            $serializer->serializeString(self::$SCHEMA_POOL_ID, $this->poolId, 0);
        }
        if (isset($this->poolCidrs)) {
            $serializer->serializeList(self::$SCHEMA_POOL_CIDRS, $this->poolCidrs, 1);
        }
        if (isset($this->localGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID, $this->localGatewayRouteTableId, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
        if (isset($this->poolArn)) {
            $serializer->serializeString(self::$SCHEMA_POOL_ARN, $this->poolArn, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->poolId,
            1 => $this->poolCidrs,
            2 => $this->localGatewayRouteTableId,
            3 => $this->tags,
            4 => $this->poolArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->poolId,
            $this->poolCidrs,
            $this->localGatewayRouteTableId,
            $this->tags,
            $this->poolArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
