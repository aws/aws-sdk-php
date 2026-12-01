<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ReservationValue;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the output of GetReservedInstancesExchangeQuote.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetReservedInstancesExchangeQuoteResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetReservedInstancesExchangeQuoteResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_IS_VALID_EXCHANGE;
    private static Schema $SCHEMA_OUTPUT_RESERVED_INSTANCES_WILL_EXPIRE_AT;
    private static Schema $SCHEMA_PAYMENT_DUE;
    private static Schema $SCHEMA_RESERVED_INSTANCE_VALUE_ROLLUP;
    private static Schema $SCHEMA_RESERVED_INSTANCE_VALUE_SET;
    private static Schema $SCHEMA_TARGET_CONFIGURATION_VALUE_ROLLUP;
    private static Schema $SCHEMA_TARGET_CONFIGURATION_VALUE_SET;
    private static Schema $SCHEMA_VALIDATION_FAILURE_REASON;

    /**
     * @param ?string $currencyCode The currency of the transaction.
     * @param ?bool $isValidExchange If true, the exchange is valid. If false, the exchange cannot be completed.
     * @param ?float $outputReservedInstancesWillExpireAt The new end date of the reservation term.
     * @param ?string $paymentDue The total true upfront charge for the exchange.
     * @param ?ReservationValue $reservedInstanceValueRollup The cost associated with the Reserved Instance.
     * @param list<\Aws\Services\Ec2\Shape\ReservedInstanceReservationValue>|null $reservedInstanceValueSet
     * @param ?ReservationValue $targetConfigurationValueRollup The cost associated with the Reserved Instance.
     * @param list<\Aws\Services\Ec2\Shape\TargetReservationValue>|null $targetConfigurationValueSet
     * @param ?string $validationFailureReason Describes the reason why the exchange cannot be completed.
     */
    public function __construct(
        public readonly ?string $currencyCode = null,
        public readonly ?bool $isValidExchange = null,
        public readonly ?float $outputReservedInstancesWillExpireAt = null,
        public readonly ?string $paymentDue = null,
        public readonly ?ReservationValue $reservedInstanceValueRollup = null,
        public readonly ?array $reservedInstanceValueSet = null,
        public readonly ?ReservationValue $targetConfigurationValueRollup = null,
        public readonly ?array $targetConfigurationValueSet = null,
        public readonly ?string $validationFailureReason = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getReservedInstancesExchangeQuoteResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENCY_CODE = $m[0];
        self::$SCHEMA_IS_VALID_EXCHANGE = $m[1];
        self::$SCHEMA_OUTPUT_RESERVED_INSTANCES_WILL_EXPIRE_AT = $m[2];
        self::$SCHEMA_PAYMENT_DUE = $m[3];
        self::$SCHEMA_RESERVED_INSTANCE_VALUE_ROLLUP = $m[4];
        self::$SCHEMA_RESERVED_INSTANCE_VALUE_SET = $m[5];
        self::$SCHEMA_TARGET_CONFIGURATION_VALUE_ROLLUP = $m[6];
        self::$SCHEMA_TARGET_CONFIGURATION_VALUE_SET = $m[7];
        self::$SCHEMA_VALIDATION_FAILURE_REASON = $m[8];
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
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode, 0);
        }
        if (isset($this->isValidExchange)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_VALID_EXCHANGE, $this->isValidExchange, 1);
        }
        if (isset($this->outputReservedInstancesWillExpireAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_OUTPUT_RESERVED_INSTANCES_WILL_EXPIRE_AT, $this->outputReservedInstancesWillExpireAt, 2);
        }
        if (isset($this->paymentDue)) {
            $serializer->serializeString(self::$SCHEMA_PAYMENT_DUE, $this->paymentDue, 3);
        }
        if (isset($this->reservedInstanceValueRollup)) {
            $serializer->serializeStruct(self::$SCHEMA_RESERVED_INSTANCE_VALUE_ROLLUP, $this->reservedInstanceValueRollup, 4);
        }
        if (isset($this->reservedInstanceValueSet)) {
            $serializer->serializeList(self::$SCHEMA_RESERVED_INSTANCE_VALUE_SET, $this->reservedInstanceValueSet, 5);
        }
        if (isset($this->targetConfigurationValueRollup)) {
            $serializer->serializeStruct(self::$SCHEMA_TARGET_CONFIGURATION_VALUE_ROLLUP, $this->targetConfigurationValueRollup, 6);
        }
        if (isset($this->targetConfigurationValueSet)) {
            $serializer->serializeList(self::$SCHEMA_TARGET_CONFIGURATION_VALUE_SET, $this->targetConfigurationValueSet, 7);
        }
        if (isset($this->validationFailureReason)) {
            $serializer->serializeString(self::$SCHEMA_VALIDATION_FAILURE_REASON, $this->validationFailureReason, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->currencyCode,
            1 => $this->isValidExchange,
            2 => $this->outputReservedInstancesWillExpireAt,
            3 => $this->paymentDue,
            4 => $this->reservedInstanceValueRollup,
            5 => $this->reservedInstanceValueSet,
            6 => $this->targetConfigurationValueRollup,
            7 => $this->targetConfigurationValueSet,
            8 => $this->validationFailureReason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->currencyCode,
            $this->isValidExchange,
            $this->outputReservedInstancesWillExpireAt,
            $this->paymentDue,
            $this->reservedInstanceValueRollup,
            $this->reservedInstanceValueSet,
            $this->targetConfigurationValueRollup,
            $this->targetConfigurationValueSet,
            $this->validationFailureReason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
