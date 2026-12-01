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

/**
 * Contains the parameters for CreateReservedInstancesListing.
 */
final class CreateReservedInstancesListingRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateReservedInstancesListingRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESERVED_INSTANCES_ID;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_PRICE_SCHEDULES;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $reservedInstancesId The ID of the active Standard Reserved Instance.
     * @param ?int $instanceCount The number of instances that are a part of a Reserved Instance account to be listed in the
     *        Reserved Instance Marketplace. This number should be less than or equal to the instance count associated with
     * the
     *        Reserved Instance ID specified in this call.
     * @param list<\Aws\Services\Ec2\Shape\PriceScheduleSpecification>|null $priceSchedules
     * @param ?string $clientToken Unique, case-sensitive identifier you provide to ensure idempotency of your listings.
     *        This helps avoid duplicate listings. For more information, see Ensuring Idempotency.
     */
    public function __construct(
        public readonly ?string $reservedInstancesId = null,
        public readonly ?int $instanceCount = null,
        public readonly ?array $priceSchedules = null,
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
        $s = Schemas::createReservedInstancesListingRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESERVED_INSTANCES_ID = $m[0];
        self::$SCHEMA_INSTANCE_COUNT = $m[1];
        self::$SCHEMA_PRICE_SCHEDULES = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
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
        if (isset($this->reservedInstancesId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_ID, $this->reservedInstancesId, 0);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 1);
        }
        if (isset($this->priceSchedules)) {
            $serializer->serializeList(self::$SCHEMA_PRICE_SCHEDULES, $this->priceSchedules, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reservedInstancesId,
            1 => $this->instanceCount,
            2 => $this->priceSchedules,
            3 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reservedInstancesId,
            $this->instanceCount,
            $this->priceSchedules,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
