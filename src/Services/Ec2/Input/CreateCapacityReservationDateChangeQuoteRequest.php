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

final class CreateCapacityReservationDateChangeQuoteRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateCapacityReservationDateChangeQuoteRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_NEW_START_DATE;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $capacityReservationId The ID of the Capacity Reservation.
     * @param ?float $newStartDate The requested new start date for the Capacity Reservation, in the ISO8601 format in the
     *        UTC time zone (YYYY-MM-DDThh:mm:ss.sssZ). The new start date must be later than the current start date and
     * within the
     *        cumulative 30-day pushout limit.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?float $newStartDate = null,
        public readonly ?string $clientToken = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createCapacityReservationDateChangeQuoteRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_NEW_START_DATE = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->newStartDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NEW_START_DATE, $this->newStartDate, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->newStartDate,
            2 => $this->clientToken,
            3 => $this->tagSpecifications,
            4 => $this->dryRun,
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
            $this->newStartDate,
            $this->clientToken,
            $this->tagSpecifications,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
