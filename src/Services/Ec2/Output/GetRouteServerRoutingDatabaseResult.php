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
final class GetRouteServerRoutingDatabaseResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetRouteServerRoutingDatabaseResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARE_ROUTES_PERSISTED;
    private static Schema $SCHEMA_ROUTES;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param ?bool $areRoutesPersisted Indicates whether routes are being persisted in the routing database.
     * @param list<\Aws\Services\Ec2\Shape\RouteServerRoute>|null $routes
     * @param ?string $nextToken The token to use to retrieve the next page of results. This value is null when there are no
     *        more results to return.
     */
    public function __construct(
        public readonly ?bool $areRoutesPersisted = null,
        public readonly ?array $routes = null,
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
        $s = Schemas::getRouteServerRoutingDatabaseResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARE_ROUTES_PERSISTED = $m[0];
        self::$SCHEMA_ROUTES = $m[1];
        self::$SCHEMA_NEXT_TOKEN = $m[2];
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
        if (isset($this->areRoutesPersisted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ARE_ROUTES_PERSISTED, $this->areRoutesPersisted, 0);
        }
        if (isset($this->routes)) {
            $serializer->serializeList(self::$SCHEMA_ROUTES, $this->routes, 1);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->areRoutesPersisted,
            1 => $this->routes,
            2 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->areRoutesPersisted,
            $this->routes,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
