<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Specifications that define the characteristics and constraints for compute instances used by the capacity provider.
 */
final class InstanceRequirements implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#InstanceRequirements';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARCHITECTURES;
    private static Schema $SCHEMA_ALLOWED_INSTANCE_TYPES;
    private static Schema $SCHEMA_EXCLUDED_INSTANCE_TYPES;

    /**
     * @param list<\Aws\Services\Lambda\Shape\Architecture>|null $architectures
     * @param list<string>|null $allowedInstanceTypes
     * @param list<string>|null $excludedInstanceTypes
     */
    public function __construct(
        public readonly ?array $architectures = null,
        public readonly ?array $allowedInstanceTypes = null,
        public readonly ?array $excludedInstanceTypes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceRequirements();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARCHITECTURES = $m[0];
        self::$SCHEMA_ALLOWED_INSTANCE_TYPES = $m[1];
        self::$SCHEMA_EXCLUDED_INSTANCE_TYPES = $m[2];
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
        if (isset($this->architectures)) {
            $serializer->serializeList(self::$SCHEMA_ARCHITECTURES, $this->architectures, 0);
        }
        if (isset($this->allowedInstanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_ALLOWED_INSTANCE_TYPES, $this->allowedInstanceTypes, 1);
        }
        if (isset($this->excludedInstanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_EXCLUDED_INSTANCE_TYPES, $this->excludedInstanceTypes, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->architectures,
            1 => $this->allowedInstanceTypes,
            2 => $this->excludedInstanceTypes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->architectures,
            $this->allowedInstanceTypes,
            $this->excludedInstanceTypes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
