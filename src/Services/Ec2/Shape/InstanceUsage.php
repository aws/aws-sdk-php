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
 * Information about the Capacity Reservation usage.
 */
final class InstanceUsage implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceUsage';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCOUNT_ID;
    private static Schema $SCHEMA_USED_INSTANCE_COUNT;

    /**
     * @param ?string $accountId The ID of the Amazon Web Services account that is making use of the Capacity Reservation.
     * @param ?int $usedInstanceCount The number of instances the Amazon Web Services account currently has in the Capacity
     *        Reservation.
     */
    public function __construct(
        public readonly ?string $accountId = null,
        public readonly ?int $usedInstanceCount = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceUsage();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCOUNT_ID = $m[0];
        self::$SCHEMA_USED_INSTANCE_COUNT = $m[1];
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
        if (isset($this->accountId)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_ID, $this->accountId, 0);
        }
        if (isset($this->usedInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_USED_INSTANCE_COUNT, $this->usedInstanceCount, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->accountId,
            1 => $this->usedInstanceCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->accountId,
            $this->usedInstanceCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
