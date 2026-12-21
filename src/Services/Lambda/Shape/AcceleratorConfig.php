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
 * The accelerator resource settings for a Lambda execution environment, including the amount of accelerator memory to
 * allocate. To use an accelerator, the function must also have a capacity provider configuration
 * (CapacityProviderConfig) for Lambda Managed Instances.
 */
final class AcceleratorConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#AcceleratorConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCELERATOR_MEMORY_SIZE;

    public readonly ?AcceleratorMemoryGB $acceleratorMemorySize;

    /**
     * @param ?AcceleratorMemoryGB $acceleratorMemorySize The minimum amount of memory (in GB) of each accelerator device
     *        exposed to the execution environment. Lambda might allocate more, depending on the accelerator instance types
     *        available. Valid values: 3, 6, 12, 16, 24, 48.
     */
    public function __construct(
        AcceleratorMemoryGB|int|null $acceleratorMemorySize = null
    ) {
        $this->acceleratorMemorySize = $acceleratorMemorySize === null || $acceleratorMemorySize instanceof AcceleratorMemoryGB ? $acceleratorMemorySize : AcceleratorMemoryGB::fromValue($acceleratorMemorySize);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::acceleratorConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCELERATOR_MEMORY_SIZE = $m[0];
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
        if (isset($this->acceleratorMemorySize)) {
            $serializer->serializeInteger(self::$SCHEMA_ACCELERATOR_MEMORY_SIZE, $this->acceleratorMemorySize->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->acceleratorMemorySize,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->acceleratorMemorySize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
