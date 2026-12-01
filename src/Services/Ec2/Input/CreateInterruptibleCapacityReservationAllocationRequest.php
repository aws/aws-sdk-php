<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ZeroSizePreference;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateInterruptibleCapacityReservationAllocationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateInterruptibleCapacityReservationAllocationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_ZERO_SIZE_PREFERENCE;

    public readonly ?ZeroSizePreference $zeroSizePreference;

    /**
     * @param ?string $capacityReservationId The ID of the source Capacity Reservation from which to create the
     *        interruptible Capacity Reservation. Your Capacity Reservation must be in active state with no end date set and
     * have
     *        available capacity for allocation.
     * @param ?int $instanceCount The number of instances to allocate from your source reservation. You can only allocate
     *        available instances (also called unused capacity).
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?ZeroSizePreference $zeroSizePreference Specifies the behavior for the interruptible Capacity Reservation when
     *        you reduce its allocation to zero instances. Specify retain to keep the interruptible Capacity Reservation
     * active at
     *        zero capacity so that you can allocate instances to it again later. Specify default to cancel the
     * interruptible
     *        Capacity Reservation and return the capacity to your source Capacity Reservation. The default value is
     * default.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?int $instanceCount = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null,
        ZeroSizePreference|string|null $zeroSizePreference = null
    ) {
        $this->zeroSizePreference = $zeroSizePreference === null || $zeroSizePreference instanceof ZeroSizePreference ? $zeroSizePreference : ZeroSizePreference::fromValue($zeroSizePreference);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createInterruptibleCapacityReservationAllocationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_INSTANCE_COUNT = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[4];
        self::$SCHEMA_ZERO_SIZE_PREFERENCE = $m[5];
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
        if (isset($this->capacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_ID, $this->capacityReservationId, 0);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 4);
        }
        if (isset($this->zeroSizePreference)) {
            $serializer->serializeString(self::$SCHEMA_ZERO_SIZE_PREFERENCE, $this->zeroSizePreference->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->instanceCount,
            2 => $this->clientToken,
            3 => $this->dryRun,
            4 => $this->tagSpecifications,
            5 => $this->zeroSizePreference,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityReservationId,
            $this->instanceCount,
            $this->clientToken,
            $this->dryRun,
            $this->tagSpecifications,
            $this->zeroSizePreference
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
