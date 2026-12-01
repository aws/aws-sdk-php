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
 * Describes the ID format for a resource.
 */
final class IdFormat implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IdFormat';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEADLINE;
    private static Schema $SCHEMA_RESOURCE;
    private static Schema $SCHEMA_USE_LONG_IDS;

    /**
     * @param ?float $deadline The date in UTC at which you are permanently switched over to using longer IDs. If a deadline
     *        is not yet available for this resource type, this field is not returned.
     * @param ?string $resource The type of resource.
     * @param ?bool $useLongIds Indicates whether longer IDs (17-character IDs) are enabled for the resource.
     */
    public function __construct(
        public readonly ?float $deadline = null,
        public readonly ?string $resource = null,
        public readonly ?bool $useLongIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::idFormat();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEADLINE = $m[0];
        self::$SCHEMA_RESOURCE = $m[1];
        self::$SCHEMA_USE_LONG_IDS = $m[2];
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
        if (isset($this->deadline)) {
            $serializer->serializeTimestamp(self::$SCHEMA_DEADLINE, $this->deadline, 0);
        }
        if (isset($this->resource)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE, $this->resource, 1);
        }
        if (isset($this->useLongIds)) {
            $serializer->serializeBoolean(self::$SCHEMA_USE_LONG_IDS, $this->useLongIds, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deadline,
            1 => $this->resource,
            2 => $this->useLongIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deadline,
            $this->resource,
            $this->useLongIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
