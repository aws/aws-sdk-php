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
 * Information about a request to assign billing of the unused capacity of a Capacity Reservation.
 */
final class CapacityReservationBillingRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationBillingRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_REQUESTED_BY;
    private static Schema $SCHEMA_UNUSED_RESERVATION_BILLING_OWNER_ID;
    private static Schema $SCHEMA_LAST_UPDATE_TIME;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_INFO;

    public readonly ?CapacityReservationBillingRequestStatus $status;

    /**
     * @param ?string $capacityReservationId The ID of the Capacity Reservation.
     * @param ?string $requestedBy The ID of the Amazon Web Services account that initiated the request.
     * @param ?string $unusedReservationBillingOwnerId The ID of the Amazon Web Services account to which the request was
     *        sent.
     * @param ?float $lastUpdateTime The date and time, in UTC time format, at which the request was initiated.
     * @param ?CapacityReservationBillingRequestStatus $status The status of the request. For more information, see View
     *        billing assignment requests for a shared Amazon EC2 Capacity Reservation.
     * @param ?string $statusMessage Information about the status.
     * @param ?CapacityReservationInfo $capacityReservationInfo Information about the Capacity Reservation.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?string $requestedBy = null,
        public readonly ?string $unusedReservationBillingOwnerId = null,
        public readonly ?float $lastUpdateTime = null,
        CapacityReservationBillingRequestStatus|string|null $status = null,
        public readonly ?string $statusMessage = null,
        public readonly ?CapacityReservationInfo $capacityReservationInfo = null
    ) {
        $this->status = $status === null || $status instanceof CapacityReservationBillingRequestStatus ? $status : CapacityReservationBillingRequestStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationBillingRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_REQUESTED_BY = $m[1];
        self::$SCHEMA_UNUSED_RESERVATION_BILLING_OWNER_ID = $m[2];
        self::$SCHEMA_LAST_UPDATE_TIME = $m[3];
        self::$SCHEMA_STATUS = $m[4];
        self::$SCHEMA_STATUS_MESSAGE = $m[5];
        self::$SCHEMA_CAPACITY_RESERVATION_INFO = $m[6];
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
        if (isset($this->requestedBy)) {
            $serializer->serializeString(self::$SCHEMA_REQUESTED_BY, $this->requestedBy, 1);
        }
        if (isset($this->unusedReservationBillingOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_UNUSED_RESERVATION_BILLING_OWNER_ID, $this->unusedReservationBillingOwnerId, 2);
        }
        if (isset($this->lastUpdateTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATE_TIME, $this->lastUpdateTime, 3);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 4);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 5);
        }
        if (isset($this->capacityReservationInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_RESERVATION_INFO, $this->capacityReservationInfo, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->requestedBy,
            2 => $this->unusedReservationBillingOwnerId,
            3 => $this->lastUpdateTime,
            4 => $this->status,
            5 => $this->statusMessage,
            6 => $this->capacityReservationInfo,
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
            $this->requestedBy,
            $this->unusedReservationBillingOwnerId,
            $this->lastUpdateTime,
            $this->status,
            $this->statusMessage,
            $this->capacityReservationInfo
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
