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
 * Configuration settings for creating and managing pre-provisioned snapshots for a Windows fast launch enabled Windows
 * AMI.
 */
final class FastLaunchSnapshotConfigurationResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FastLaunchSnapshotConfigurationResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TARGET_RESOURCE_COUNT;

    /**
     * @param ?int $targetResourceCount The number of pre-provisioned snapshots requested to keep on hand for a Windows fast
     *        launch enabled AMI.
     */
    public function __construct(
        public readonly ?int $targetResourceCount = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fastLaunchSnapshotConfigurationResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TARGET_RESOURCE_COUNT = $m[0];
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
        if (isset($this->targetResourceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_RESOURCE_COUNT, $this->targetResourceCount, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->targetResourceCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->targetResourceCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
