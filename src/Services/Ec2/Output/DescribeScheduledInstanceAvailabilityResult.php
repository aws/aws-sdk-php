<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the output of DescribeScheduledInstanceAvailability.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class DescribeScheduledInstanceAvailabilityResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeScheduledInstanceAvailabilityResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_SCHEDULED_INSTANCE_AVAILABILITY_SET;

    /**
     * @param ?string $nextToken The token required to retrieve the next set of results. This value is null when there are
     *        no more results to return.
     * @param list<\Aws\Services\Ec2\Shape\ScheduledInstanceAvailability>|null $scheduledInstanceAvailabilitySet
     */
    public function __construct(
        public readonly ?string $nextToken = null,
        public readonly ?array $scheduledInstanceAvailabilitySet = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeScheduledInstanceAvailabilityResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEXT_TOKEN = $m[0];
        self::$SCHEMA_SCHEDULED_INSTANCE_AVAILABILITY_SET = $m[1];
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
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 0);
        }
        if (isset($this->scheduledInstanceAvailabilitySet)) {
            $serializer->serializeList(self::$SCHEMA_SCHEDULED_INSTANCE_AVAILABILITY_SET, $this->scheduledInstanceAvailabilitySet, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->nextToken,
            1 => $this->scheduledInstanceAvailabilitySet,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->nextToken,
            $this->scheduledInstanceAvailabilitySet
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
