<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ApplyCancellationCharges;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CancelCapacityReservationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CancelCapacityReservationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_APPLY_CANCELLATION_CHARGES;
    private static Schema $SCHEMA_QUOTE_ID;

    public readonly ?ApplyCancellationCharges $applyCancellationCharges;

    /**
     * @param ?string $capacityReservationId The ID of the Capacity Reservation to be cancelled.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?ApplyCancellationCharges $applyCancellationCharges Specifies the cancellation charge type to apply when
     *        cancelling a future-dated Capacity Reservation during its commitment duration. Possible values include
     *        commitment-wind-down, which continues billing for the remaining commitment duration without delivering
     * capacity.
     * @param ?string $quoteId The ID of the cancellation quote to use for the cancellation. You can generate a cancellation
     *        quote by using the CreateCapacityReservationCancellationQuote action. The cancellation quote must be in an
     * active
     *        state.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?bool $dryRun = null,
        ApplyCancellationCharges|string|null $applyCancellationCharges = null,
        public readonly ?string $quoteId = null
    ) {
        $this->applyCancellationCharges = $applyCancellationCharges === null || $applyCancellationCharges instanceof ApplyCancellationCharges ? $applyCancellationCharges : ApplyCancellationCharges::fromValue($applyCancellationCharges);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cancelCapacityReservationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_APPLY_CANCELLATION_CHARGES = $m[2];
        self::$SCHEMA_QUOTE_ID = $m[3];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->applyCancellationCharges)) {
            $serializer->serializeString(self::$SCHEMA_APPLY_CANCELLATION_CHARGES, $this->applyCancellationCharges->value, 2);
        }
        if (isset($this->quoteId)) {
            $serializer->serializeString(self::$SCHEMA_QUOTE_ID, $this->quoteId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->dryRun,
            2 => $this->applyCancellationCharges,
            3 => $this->quoteId,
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
            $this->dryRun,
            $this->applyCancellationCharges,
            $this->quoteId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
