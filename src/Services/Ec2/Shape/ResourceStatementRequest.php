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
 * Describes a resource statement.
 */
final class ResourceStatementRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ResourceStatementRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCES;
    private static Schema $SCHEMA_RESOURCE_TYPES;

    /**
     * @param list<string>|null $resources
     * @param list<string>|null $resourceTypes
     */
    public function __construct(
        public readonly ?array $resources = null,
        public readonly ?array $resourceTypes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::resourceStatementRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCES = $m[0];
        self::$SCHEMA_RESOURCE_TYPES = $m[1];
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
        if (isset($this->resources)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCES, $this->resources, 0);
        }
        if (isset($this->resourceTypes)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_TYPES, $this->resourceTypes, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resources,
            1 => $this->resourceTypes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resources,
            $this->resourceTypes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
