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
 * Describes a Capacity Reservation modification quote, which provides the terms for changing the start date or the
 * commitment of a future-dated Capacity Reservation.
 */
final class CapacityReservationModificationQuote implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationModificationQuote';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_MODIFICATION_QUOTE_ID;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_EXPIRATION_TIME;
    private static Schema $SCHEMA_QUOTE_STATE;
    private static Schema $SCHEMA_CURRENT_CONFIGURATION;
    private static Schema $SCHEMA_MODIFICATION_TERMS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?CapacityReservationModificationQuoteState $quoteState;

    /**
     * @param ?string $capacityReservationModificationQuoteId The ID of the modification quote.
     * @param ?string $capacityReservationId The ID of the Capacity Reservation associated with the modification quote.
     * @param ?float $createTime The date and time at which the modification quote was created.
     * @param ?float $expirationTime The date and time at which the modification quote expires.
     * @param ?CapacityReservationModificationQuoteState $quoteState The state of the modification quote itself. Possible
     *        values are: active - The quote can still be used. expired - The quote can no longer be used. A quote becomes
     * expired
     *        at its expirationTime.
     * @param ?ModificationQuoteCurrentConfiguration $currentConfiguration The configuration that the Capacity Reservation
     *        has at the time the quote was generated.
     * @param ?ModificationTerms $modificationTerms The terms of the modification, including the configuration that the
     *        Capacity Reservation will have if you accept them by using ModifyCapacityReservation.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $capacityReservationModificationQuoteId = null,
        public readonly ?string $capacityReservationId = null,
        public readonly ?float $createTime = null,
        public readonly ?float $expirationTime = null,
        CapacityReservationModificationQuoteState|string|null $quoteState = null,
        public readonly ?ModificationQuoteCurrentConfiguration $currentConfiguration = null,
        public readonly ?ModificationTerms $modificationTerms = null,
        public readonly ?array $tags = null
    ) {
        $this->quoteState = $quoteState === null || $quoteState instanceof CapacityReservationModificationQuoteState ? $quoteState : CapacityReservationModificationQuoteState::fromValue($quoteState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationModificationQuote();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_MODIFICATION_QUOTE_ID = $m[0];
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[1];
        self::$SCHEMA_CREATE_TIME = $m[2];
        self::$SCHEMA_EXPIRATION_TIME = $m[3];
        self::$SCHEMA_QUOTE_STATE = $m[4];
        self::$SCHEMA_CURRENT_CONFIGURATION = $m[5];
        self::$SCHEMA_MODIFICATION_TERMS = $m[6];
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
        if (isset($this->capacityReservationModificationQuoteId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_MODIFICATION_QUOTE_ID, $this->capacityReservationModificationQuoteId, 0);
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
        if (isset($this->modificationTerms)) {
            $serializer->serializeStruct(self::$SCHEMA_MODIFICATION_TERMS, $this->modificationTerms, 6);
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
            0 => $this->capacityReservationModificationQuoteId,
            1 => $this->capacityReservationId,
            2 => $this->createTime,
            3 => $this->expirationTime,
            4 => $this->quoteState,
            5 => $this->currentConfiguration,
            6 => $this->modificationTerms,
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
            $this->capacityReservationModificationQuoteId,
            $this->capacityReservationId,
            $this->createTime,
            $this->expirationTime,
            $this->quoteState,
            $this->currentConfiguration,
            $this->modificationTerms,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
