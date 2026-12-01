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
 * Describes a Capacity Reservation cancellation quote, which provides the cancellation terms for cancelling a
 * future-dated Capacity Reservation during its commitment duration.
 */
final class CapacityReservationCancellationQuote implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationCancellationQuote';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_CANCELLATION_QUOTE_ID;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_EXPIRATION_TIME;
    private static Schema $SCHEMA_QUOTE_STATE;
    private static Schema $SCHEMA_CURRENT_CONFIGURATION;
    private static Schema $SCHEMA_CANCELLATION_TERMS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?CapacityReservationCancellationQuoteState $quoteState;

    /**
     * @param ?string $capacityReservationCancellationQuoteId The ID of the cancellation quote.
     * @param ?string $capacityReservationId The ID of the Capacity Reservation associated with the cancellation quote.
     * @param ?float $createTime The date and time at which the cancellation quote was created.
     * @param ?float $expirationTime The date and time at which the cancellation quote expires.
     * @param ?CapacityReservationCancellationQuoteState $quoteState The state of the cancellation quote. Possible values
     *        include pending, active, and expired.
     * @param ?CapacityReservationConfiguration $currentConfiguration The current configuration of the Capacity Reservation.
     * @param list<\Aws\Services\Ec2\Shape\CancellationTerms>|null $cancellationTerms
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $capacityReservationCancellationQuoteId = null,
        public readonly ?string $capacityReservationId = null,
        public readonly ?float $createTime = null,
        public readonly ?float $expirationTime = null,
        CapacityReservationCancellationQuoteState|string|null $quoteState = null,
        public readonly ?CapacityReservationConfiguration $currentConfiguration = null,
        public readonly ?array $cancellationTerms = null,
        public readonly ?array $tags = null
    ) {
        $this->quoteState = $quoteState === null || $quoteState instanceof CapacityReservationCancellationQuoteState ? $quoteState : CapacityReservationCancellationQuoteState::fromValue($quoteState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationCancellationQuote();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_CANCELLATION_QUOTE_ID = $m[0];
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[1];
        self::$SCHEMA_CREATE_TIME = $m[2];
        self::$SCHEMA_EXPIRATION_TIME = $m[3];
        self::$SCHEMA_QUOTE_STATE = $m[4];
        self::$SCHEMA_CURRENT_CONFIGURATION = $m[5];
        self::$SCHEMA_CANCELLATION_TERMS = $m[6];
        self::$SCHEMA_TAGS = $m[7];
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
        if (isset($this->capacityReservationCancellationQuoteId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_CANCELLATION_QUOTE_ID, $this->capacityReservationCancellationQuoteId, 0);
        }
        if (isset($this->capacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_ID, $this->capacityReservationId, 1);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 2);
        }
        if (isset($this->expirationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION_TIME, $this->expirationTime, 3);
        }
        if (isset($this->quoteState)) {
            $serializer->serializeString(self::$SCHEMA_QUOTE_STATE, $this->quoteState->value, 4);
        }
        if (isset($this->currentConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_CURRENT_CONFIGURATION, $this->currentConfiguration, 5);
        }
        if (isset($this->cancellationTerms)) {
            $serializer->serializeList(self::$SCHEMA_CANCELLATION_TERMS, $this->cancellationTerms, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationCancellationQuoteId,
            1 => $this->capacityReservationId,
            2 => $this->createTime,
            3 => $this->expirationTime,
            4 => $this->quoteState,
            5 => $this->currentConfiguration,
            6 => $this->cancellationTerms,
            7 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityReservationCancellationQuoteId,
            $this->capacityReservationId,
            $this->createTime,
            $this->expirationTime,
            $this->quoteState,
            $this->currentConfiguration,
            $this->cancellationTerms,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
