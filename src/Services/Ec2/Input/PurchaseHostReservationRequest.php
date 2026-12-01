<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CurrencyCodeValues;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class PurchaseHostReservationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PurchaseHostReservationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HOST_ID_SET;
    private static Schema $SCHEMA_OFFERING_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_LIMIT_PRICE;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?CurrencyCodeValues $currencyCode;

    /**
     * @param list<string>|null $hostIdSet
     * @param ?string $offeringId The ID of the offering.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring Idempotency.
     * @param ?CurrencyCodeValues $currencyCode The currency in which the totalUpfrontPrice, LimitPrice, and
     *        totalHourlyPrice amounts are specified. At this time, the only supported currency is USD.
     * @param ?string $limitPrice The specified limit is checked against the total upfront cost of the reservation
     *        (calculated as the offering's upfront cost multiplied by the host count). If the total upfront cost is greater
     * than
     *        the specified price limit, the request fails. This is used to ensure that the purchase does not exceed the
     * expected
     *        upfront cost of the purchase. At this time, the only supported currency is USD. For example, to indicate a
     * limit
     *        price of USD 100, specify 100.00.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?array $hostIdSet = null,
        public readonly ?string $offeringId = null,
        public readonly ?string $clientToken = null,
        CurrencyCodeValues|string|null $currencyCode = null,
        public readonly ?string $limitPrice = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->currencyCode = $currencyCode === null || $currencyCode instanceof CurrencyCodeValues ? $currencyCode : CurrencyCodeValues::fromValue($currencyCode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::purchaseHostReservationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HOST_ID_SET = $m[0];
        self::$SCHEMA_OFFERING_ID = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_CURRENCY_CODE = $m[3];
        self::$SCHEMA_LIMIT_PRICE = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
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
        if (isset($this->hostIdSet)) {
            $serializer->serializeList(self::$SCHEMA_HOST_ID_SET, $this->hostIdSet, 0);
        }
        if (isset($this->offeringId)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_ID, $this->offeringId, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode->value, 3);
        }
        if (isset($this->limitPrice)) {
            $serializer->serializeString(self::$SCHEMA_LIMIT_PRICE, $this->limitPrice, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->hostIdSet,
            1 => $this->offeringId,
            2 => $this->clientToken,
            3 => $this->currencyCode,
            4 => $this->limitPrice,
            5 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->hostIdSet,
            $this->offeringId,
            $this->clientToken,
            $this->currencyCode,
            $this->limitPrice,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
