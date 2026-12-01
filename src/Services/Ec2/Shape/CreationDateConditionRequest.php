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
 * The maximum age for allowed images.
 */
final class CreationDateConditionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreationDateConditionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAXIMUM_DAYS_SINCE_CREATED;

    /**
     * @param ?int $maximumDaysSinceCreated The maximum number of days that have elapsed since the image was created. For
     *        example, a value of 300 allows images that were created within the last 300 days.
     */
    public function __construct(
        public readonly ?int $maximumDaysSinceCreated = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::creationDateConditionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAXIMUM_DAYS_SINCE_CREATED = $m[0];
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
        if (isset($this->maximumDaysSinceCreated)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_DAYS_SINCE_CREATED, $this->maximumDaysSinceCreated, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->maximumDaysSinceCreated,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->maximumDaysSinceCreated
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
