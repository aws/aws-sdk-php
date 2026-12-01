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
final class DescribeFleetInstancesResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeFleetInstancesResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACTIVE_INSTANCES;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_FLEET_ID;

    /**
     * @param list<\Aws\Services\Ec2\Shape\ActiveInstance>|null $activeInstances
     * @param ?string $nextToken The token to include in another request to get the next page of items. This value is null
     *        when there are no more items to return.
     * @param ?string $fleetId The ID of the EC2 Fleet.
     */
    public function __construct(
        public readonly ?array $activeInstances = null,
        public readonly ?string $nextToken = null,
        public readonly ?string $fleetId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeFleetInstancesResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACTIVE_INSTANCES = $m[0];
        self::$SCHEMA_NEXT_TOKEN = $m[1];
        self::$SCHEMA_FLEET_ID = $m[2];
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
        if (isset($this->activeInstances)) {
            $serializer->serializeList(self::$SCHEMA_ACTIVE_INSTANCES, $this->activeInstances, 0);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 1);
        }
        if (isset($this->fleetId)) {
            $serializer->serializeString(self::$SCHEMA_FLEET_ID, $this->fleetId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->activeInstances,
            1 => $this->nextToken,
            2 => $this->fleetId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->activeInstances,
            $this->nextToken,
            $this->fleetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
