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
 * Specifies a scope of network resources for a scope-based policy association.
 */
final class FlexCostAllocationNetworkResourceScope implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationNetworkResourceScope';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_IDS;

    public readonly ?FlexCostAllocationNetworkResourceScopeType $resourceType;

    /**
     * @param ?FlexCostAllocationNetworkResourceScopeType $resourceType The type of scope. This parameter is required. Valid
     *        values are account, vpc, and subnet.
     * @param list<string>|null $resourceIds
     */
    public function __construct(
        FlexCostAllocationNetworkResourceScopeType|string|null $resourceType = null,
        public readonly ?array $resourceIds = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof FlexCostAllocationNetworkResourceScopeType ? $resourceType : FlexCostAllocationNetworkResourceScopeType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::flexCostAllocationNetworkResourceScope();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_TYPE = $m[0];
        self::$SCHEMA_RESOURCE_IDS = $m[1];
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
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 0);
        }
        if (isset($this->resourceIds)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_IDS, $this->resourceIds, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceType,
            1 => $this->resourceIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceType,
            $this->resourceIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
