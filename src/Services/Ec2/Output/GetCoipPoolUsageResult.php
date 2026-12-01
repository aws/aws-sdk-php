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
final class GetCoipPoolUsageResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetCoipPoolUsageResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_COIP_POOL_ID;
    private static Schema $SCHEMA_COIP_ADDRESS_USAGES;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param ?string $coipPoolId The ID of the customer-owned address pool.
     * @param list<\Aws\Services\Ec2\Shape\CoipAddressUsage>|null $coipAddressUsages
     * @param ?string $localGatewayRouteTableId The ID of the local gateway route table.
     * @param ?string $nextToken The token to use to retrieve the next page of results. This value is null when there are no
     *        more results to return.
     */
    public function __construct(
        public readonly ?string $coipPoolId = null,
        public readonly ?array $coipAddressUsages = null,
        public readonly ?string $localGatewayRouteTableId = null,
        public readonly ?string $nextToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCoipPoolUsageResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_COIP_POOL_ID = $m[0];
        self::$SCHEMA_COIP_ADDRESS_USAGES = $m[1];
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID = $m[2];
        self::$SCHEMA_NEXT_TOKEN = $m[3];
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
        if (isset($this->coipPoolId)) {
            $serializer->serializeString(self::$SCHEMA_COIP_POOL_ID, $this->coipPoolId, 0);
        }
        if (isset($this->coipAddressUsages)) {
            $serializer->serializeList(self::$SCHEMA_COIP_ADDRESS_USAGES, $this->coipAddressUsages, 1);
        }
        if (isset($this->localGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID, $this->localGatewayRouteTableId, 2);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->coipPoolId,
            1 => $this->coipAddressUsages,
            2 => $this->localGatewayRouteTableId,
            3 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->coipPoolId,
            $this->coipAddressUsages,
            $this->localGatewayRouteTableId,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
