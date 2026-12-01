<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class MoveCapacityReservationInstancesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MoveCapacityReservationInstancesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_DESTINATION_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $sourceCapacityReservationId The ID of the Capacity Reservation from which you want to move capacity.
     * @param ?string $destinationCapacityReservationId The ID of the Capacity Reservation that you want to move capacity
     *        into.
     * @param ?int $instanceCount The number of instances that you want to move from the source Capacity Reservation.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     */
    public function __construct(
        public readonly ?string $sourceCapacityReservationId = null,
        public readonly ?string $destinationCapacityReservationId = null,
        public readonly ?int $instanceCount = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::moveCapacityReservationInstancesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_DESTINATION_CAPACITY_RESERVATION_ID = $m[1];
        self::$SCHEMA_INSTANCE_COUNT = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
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
        if (isset($this->sourceCapacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_CAPACITY_RESERVATION_ID, $this->sourceCapacityReservationId, 0);
        }
        if (isset($this->destinationCapacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CAPACITY_RESERVATION_ID, $this->destinationCapacityReservationId, 1);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceCapacityReservationId,
            1 => $this->destinationCapacityReservationId,
            2 => $this->instanceCount,
            3 => $this->dryRun,
            4 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceCapacityReservationId,
            $this->destinationCapacityReservationId,
            $this->instanceCount,
            $this->dryRun,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
