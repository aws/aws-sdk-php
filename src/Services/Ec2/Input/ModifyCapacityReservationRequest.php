<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\EndDateType;
use Aws\Services\Ec2\Shape\InstanceMatchCriteria;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyCapacityReservationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyCapacityReservationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_END_DATE_TYPE;
    private static Schema $SCHEMA_ACCEPT;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ADDITIONAL_INFO;
    private static Schema $SCHEMA_INSTANCE_MATCH_CRITERIA;
    private static Schema $SCHEMA_ACCEPT_MODIFICATION_TERMS;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_QUOTE_ID;

    public readonly ?EndDateType $endDateType;
    public readonly ?InstanceMatchCriteria $instanceMatchCriteria;

    /**
     * @param ?string $capacityReservationId The ID of the Capacity Reservation.
     * @param ?int $instanceCount The number of instances for which to reserve capacity. The number of instances can't be
     *        increased or decreased by more than 1000 in a single request.
     * @param ?float $endDate The date and time at which the Capacity Reservation expires. When a Capacity Reservation
     *        expires, the reserved capacity is released and you can no longer launch instances into it. The Capacity
     * Reservation's
     *        state changes to expired when it reaches its end date and time. The Capacity Reservation is cancelled within
     * an hour
     *        from the specified time. For example, if you specify 5/31/2019, 13:30:55, the Capacity Reservation is
     * guaranteed to
     *        end between 13:30:55 and 14:30:55 on 5/31/2019. You must provide an EndDate value if EndDateType is limited.
     * Omit
     *        EndDate if EndDateType is unlimited.
     * @param ?EndDateType $endDateType Indicates the way in which the Capacity Reservation ends. A Capacity Reservation can
     *        have one of the following end types: unlimited - The Capacity Reservation remains active until you explicitly
     * cancel
     *        it. Do not provide an EndDate value if EndDateType is unlimited. limited - The Capacity Reservation expires
     *        automatically at a specified date and time. You must provide an EndDate value if EndDateType is limited.
     * @param ?bool $accept Reserved. Capacity Reservations you have created are accepted by default.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $additionalInfo Reserved for future use.
     * @param ?InstanceMatchCriteria $instanceMatchCriteria The matching criteria (instance eligibility) that you want to
     *        use in the modified Capacity Reservation. If you change the instance eligibility of an existing Capacity
     * Reservation
     *        from targeted to open, any running instances that match the attributes of the Capacity Reservation, have the
     *        CapacityReservationPreference set to open, and are not yet running in the Capacity Reservation, will
     * automatically
     *        use the modified Capacity Reservation. To modify the instance eligibility, the Capacity Reservation must be
     *        completely idle (zero usage).
     * @param ?bool $acceptModificationTerms Indicates that you accept the modification terms of the quote identified by
     *        QuoteId. To apply a quoted modification, set this parameter to true.
     * @param ?float $startDate The new start date for the Capacity Reservation, in the ISO8601 format in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ). Applies to future-dated Capacity Reservations only. Requires a quote from
     *        CreateCapacityReservationDateChangeQuote; pass the quote ID in QuoteId with AcceptModificationTerms set to
     * true.
     * @param ?string $quoteId The ID of the quote that describes the modification you want to apply. Generate a quote by
     *        using CreateCapacityReservationDateChangeQuote. The quote must be in the active state, and each quote can be
     * used
     *        only once.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?int $instanceCount = null,
        public readonly ?float $endDate = null,
        EndDateType|string|null $endDateType = null,
        public readonly ?bool $accept = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $additionalInfo = null,
        InstanceMatchCriteria|string|null $instanceMatchCriteria = null,
        public readonly ?bool $acceptModificationTerms = null,
        public readonly ?float $startDate = null,
        public readonly ?string $quoteId = null
    ) {
        $this->endDateType = $endDateType === null || $endDateType instanceof EndDateType ? $endDateType : EndDateType::fromValue($endDateType);
        $this->instanceMatchCriteria = $instanceMatchCriteria === null || $instanceMatchCriteria instanceof InstanceMatchCriteria ? $instanceMatchCriteria : InstanceMatchCriteria::fromValue($instanceMatchCriteria);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyCapacityReservationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_INSTANCE_COUNT = $m[1];
        self::$SCHEMA_END_DATE = $m[2];
        self::$SCHEMA_END_DATE_TYPE = $m[3];
        self::$SCHEMA_ACCEPT = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_ADDITIONAL_INFO = $m[6];
        self::$SCHEMA_INSTANCE_MATCH_CRITERIA = $m[7];
        self::$SCHEMA_ACCEPT_MODIFICATION_TERMS = $m[8];
        self::$SCHEMA_START_DATE = $m[9];
        self::$SCHEMA_QUOTE_ID = $m[10];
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
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 2);
        }
        if (isset($this->endDateType)) {
            $serializer->serializeString(self::$SCHEMA_END_DATE_TYPE, $this->endDateType->value, 3);
        }
        if (isset($this->accept)) {
            $serializer->serializeBoolean(self::$SCHEMA_ACCEPT, $this->accept, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->additionalInfo)) {
            $serializer->serializeString(self::$SCHEMA_ADDITIONAL_INFO, $this->additionalInfo, 6);
        }
        if (isset($this->instanceMatchCriteria)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_MATCH_CRITERIA, $this->instanceMatchCriteria->value, 7);
        }
        if (isset($this->acceptModificationTerms)) {
            $serializer->serializeBoolean(self::$SCHEMA_ACCEPT_MODIFICATION_TERMS, $this->acceptModificationTerms, 8);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 9);
        }
        if (isset($this->quoteId)) {
            $serializer->serializeString(self::$SCHEMA_QUOTE_ID, $this->quoteId, 10);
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
            2 => $this->endDate,
            3 => $this->endDateType,
            4 => $this->accept,
            5 => $this->dryRun,
            6 => $this->additionalInfo,
            7 => $this->instanceMatchCriteria,
            8 => $this->acceptModificationTerms,
            9 => $this->startDate,
            10 => $this->quoteId,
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
            $this->endDate,
            $this->endDateType,
            $this->accept,
            $this->dryRun,
            $this->additionalInfo,
            $this->instanceMatchCriteria,
            $this->acceptModificationTerms,
            $this->startDate,
            $this->quoteId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
