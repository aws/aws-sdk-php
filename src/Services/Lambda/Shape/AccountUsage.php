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
 * The number of functions and amount of storage in use.
 */
final class AccountUsage implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#AccountUsage';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOTAL_CODE_SIZE;
    private static Schema $SCHEMA_FUNCTION_COUNT;

    public readonly int $totalCodeSize;
    public readonly int $functionCount;

    /**
     * @param ?int $totalCodeSize The amount of storage space, in bytes, that's being used by deployment packages and layer
     *        archives.
     * @param ?int $functionCount The number of Lambda functions.
     */
    public function __construct(
        ?int $totalCodeSize = null,
        ?int $functionCount = null
    ) {
        $this->totalCodeSize = $totalCodeSize ?? 0;
        $this->functionCount = $functionCount ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::accountUsage();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOTAL_CODE_SIZE = $m[0];
        self::$SCHEMA_FUNCTION_COUNT = $m[1];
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
        $serializer->serializeInteger(self::$SCHEMA_TOTAL_CODE_SIZE, $this->totalCodeSize, 0);
        $serializer->serializeInteger(self::$SCHEMA_FUNCTION_COUNT, $this->functionCount, 1);
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->totalCodeSize,
            1 => $this->functionCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->totalCodeSize,
            $this->functionCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
