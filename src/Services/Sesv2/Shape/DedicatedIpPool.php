<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains information about a dedicated IP pool.
 */
final class DedicatedIpPool implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DedicatedIpPool';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POOL_NAME;
    private static Schema $SCHEMA_SCALING_MODE;

    public readonly ?ScalingMode $scalingMode;

    /**
     * @param ?string $poolName The name of the dedicated IP pool.
     * @param ?ScalingMode $scalingMode The type of the dedicated IP pool. STANDARD – A dedicated IP pool where you can
     *        control which IPs are part of the pool. MANAGED – A dedicated IP pool where the reputation and number of IPs
     * are
     *        automatically managed by Amazon SES.
     */
    public function __construct(
        public readonly ?string $poolName = null,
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
        $s = Schemas::dedicatedIpPool();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POOL_NAME = $m[0];
        self::$SCHEMA_SCALING_MODE = $m[1];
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
        if (isset($this->scalingMode)) {
            $serializer->serializeString(self::$SCHEMA_SCALING_MODE, $this->scalingMode->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->poolName,
            1 => $this->scalingMode,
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
            $this->scalingMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
