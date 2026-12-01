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
 * @implements \ArrayAccess<string, mixed>
 */
final class CancelCapacityReservationFleetsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CancelCapacityReservationFleetsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUCCESSFUL_FLEET_CANCELLATIONS;
    private static Schema $SCHEMA_FAILED_FLEET_CANCELLATIONS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\CapacityReservationFleetCancellationState>|null $successfulFleetCancellations
     * @param list<\Aws\Services\Ec2\Shape\FailedCapacityReservationFleetCancellationResult>|null $failedFleetCancellations
     */
    public function __construct(
        public readonly ?array $successfulFleetCancellations = null,
        public readonly ?array $failedFleetCancellations = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cancelCapacityReservationFleetsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUCCESSFUL_FLEET_CANCELLATIONS = $m[0];
        self::$SCHEMA_FAILED_FLEET_CANCELLATIONS = $m[1];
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
        if (isset($this->successfulFleetCancellations)) {
            $serializer->serializeList(self::$SCHEMA_SUCCESSFUL_FLEET_CANCELLATIONS, $this->successfulFleetCancellations, 0);
        }
        if (isset($this->failedFleetCancellations)) {
            $serializer->serializeList(self::$SCHEMA_FAILED_FLEET_CANCELLATIONS, $this->failedFleetCancellations, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->successfulFleetCancellations,
            1 => $this->failedFleetCancellations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->successfulFleetCancellations,
            $this->failedFleetCancellations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
