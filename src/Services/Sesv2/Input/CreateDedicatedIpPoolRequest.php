<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ScalingMode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to create a new dedicated IP pool.
 */
final class CreateDedicatedIpPoolRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateDedicatedIpPoolRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POOL_NAME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SCALING_MODE;

    public readonly ?ScalingMode $scalingMode;

    /**
     * @param ?string $poolName The name of the dedicated IP pool.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     * @param ?ScalingMode $scalingMode The type of scaling mode.
     */
    public function __construct(
        public readonly ?string $poolName = null,
        public readonly ?array $tags = null,
        ScalingMode|string|null $scalingMode = null
    ) {
        $this->scalingMode = $scalingMode === null || $scalingMode instanceof ScalingMode ? $scalingMode : ScalingMode::fromValue($scalingMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createDedicatedIpPoolRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POOL_NAME = $m[0];
        self::$SCHEMA_TAGS = $m[1];
        self::$SCHEMA_SCALING_MODE = $m[2];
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
        if (isset($this->poolName)) {
            $serializer->serializeString(self::$SCHEMA_POOL_NAME, $this->poolName, 0);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 1);
        }
        if (isset($this->scalingMode)) {
            $serializer->serializeString(self::$SCHEMA_SCALING_MODE, $this->scalingMode->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->poolName,
            1 => $this->tags,
            2 => $this->scalingMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->poolName,
            $this->tags,
            $this->scalingMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
