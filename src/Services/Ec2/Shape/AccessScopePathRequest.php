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
 * Describes a path.
 */
final class AccessScopePathRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AccessScopePathRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_THROUGH_RESOURCES;

    /**
     * @param ?PathStatementRequest $source The source.
     * @param ?PathStatementRequest $destination The destination.
     * @param list<\Aws\Services\Ec2\Shape\ThroughResourcesStatementRequest>|null $throughResources
     */
    public function __construct(
        public readonly ?PathStatementRequest $source = null,
        public readonly ?PathStatementRequest $destination = null,
        public readonly ?array $throughResources = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::accessScopePathRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE = $m[0];
        self::$SCHEMA_DESTINATION = $m[1];
        self::$SCHEMA_THROUGH_RESOURCES = $m[2];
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
        if (isset($this->source)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE, $this->source, 0);
        }
        if (isset($this->destination)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION, $this->destination, 1);
        }
        if (isset($this->throughResources)) {
            $serializer->serializeList(self::$SCHEMA_THROUGH_RESOURCES, $this->throughResources, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->source,
            1 => $this->destination,
            2 => $this->throughResources,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->source,
            $this->destination,
            $this->throughResources
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
