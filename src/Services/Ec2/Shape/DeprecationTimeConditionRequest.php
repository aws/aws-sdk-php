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
 * The maximum period since deprecation for allowed images.
 */
final class DeprecationTimeConditionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeprecationTimeConditionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAXIMUM_DAYS_SINCE_DEPRECATED;

    /**
     * @param ?int $maximumDaysSinceDeprecated The maximum number of days that have elapsed since the image was deprecated.
     *        Set to 0 to exclude all deprecated images.
     */
    public function __construct(
        public readonly ?int $maximumDaysSinceDeprecated = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deprecationTimeConditionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAXIMUM_DAYS_SINCE_DEPRECATED = $m[0];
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
        if (isset($this->maximumDaysSinceDeprecated)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_DAYS_SINCE_DEPRECATED, $this->maximumDaysSinceDeprecated, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->maximumDaysSinceDeprecated,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->maximumDaysSinceDeprecated
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
