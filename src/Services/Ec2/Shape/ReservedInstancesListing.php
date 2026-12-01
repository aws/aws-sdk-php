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
 * Describes a Reserved Instance listing.
 */
final class ReservedInstancesListing implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedInstancesListing';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_INSTANCE_COUNTS;
    private static Schema $SCHEMA_PRICE_SCHEDULES;
    private static Schema $SCHEMA_RESERVED_INSTANCES_ID;
    private static Schema $SCHEMA_RESERVED_INSTANCES_LISTING_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_UPDATE_DATE;

    public readonly ?ListingStatus $status;

    /**
     * @param ?string $clientToken A unique, case-sensitive key supplied by the client to ensure that the request is
     *        idempotent. For more information, see Ensuring Idempotency.
     * @param ?float $createDate The time the listing was created.
     * @param list<\Aws\Services\Ec2\Shape\InstanceCount>|null $instanceCounts
     * @param list<\Aws\Services\Ec2\Shape\PriceSchedule>|null $priceSchedules
     * @param ?string $reservedInstancesId The ID of the Reserved Instance.
     * @param ?string $reservedInstancesListingId The ID of the Reserved Instance listing.
     * @param ?ListingStatus $status The status of the Reserved Instance listing.
     * @param ?string $statusMessage The reason for the current status of the Reserved Instance listing. The response can be
     *        blank.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?float $updateDate The last modified timestamp of the listing.
     */
    public function __construct(
        public readonly ?string $clientToken = null,
        public readonly ?float $createDate = null,
        public readonly ?array $instanceCounts = null,
        public readonly ?array $priceSchedules = null,
        public readonly ?string $reservedInstancesId = null,
        public readonly ?string $reservedInstancesListingId = null,
        ListingStatus|string|null $status = null,
        public readonly ?string $statusMessage = null,
        public readonly ?array $tags = null,
        public readonly ?float $updateDate = null
    ) {
        $this->status = $status === null || $status instanceof ListingStatus ? $status : ListingStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservedInstancesListing();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_TOKEN = $m[0];
        self::$SCHEMA_CREATE_DATE = $m[1];
        self::$SCHEMA_INSTANCE_COUNTS = $m[2];
        self::$SCHEMA_PRICE_SCHEDULES = $m[3];
        self::$SCHEMA_RESERVED_INSTANCES_ID = $m[4];
        self::$SCHEMA_RESERVED_INSTANCES_LISTING_ID = $m[5];
        self::$SCHEMA_STATUS = $m[6];
        self::$SCHEMA_STATUS_MESSAGE = $m[7];
        self::$SCHEMA_TAGS = $m[8];
        self::$SCHEMA_UPDATE_DATE = $m[9];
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
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 0);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 1);
        }
        if (isset($this->instanceCounts)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_COUNTS, $this->instanceCounts, 2);
        }
        if (isset($this->priceSchedules)) {
            $serializer->serializeList(self::$SCHEMA_PRICE_SCHEDULES, $this->priceSchedules, 3);
        }
        if (isset($this->reservedInstancesId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_ID, $this->reservedInstancesId, 4);
        }
        if (isset($this->reservedInstancesListingId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_LISTING_ID, $this->reservedInstancesListingId, 5);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 6);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
        if (isset($this->updateDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATE_DATE, $this->updateDate, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientToken,
            1 => $this->createDate,
            2 => $this->instanceCounts,
            3 => $this->priceSchedules,
            4 => $this->reservedInstancesId,
            5 => $this->reservedInstancesListingId,
            6 => $this->status,
            7 => $this->statusMessage,
            8 => $this->tags,
            9 => $this->updateDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientToken,
            $this->createDate,
            $this->instanceCounts,
            $this->priceSchedules,
            $this->reservedInstancesId,
            $this->reservedInstancesListingId,
            $this->status,
            $this->statusMessage,
            $this->tags,
            $this->updateDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
