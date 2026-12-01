<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class FilterByDimension implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#FilterByDimension';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function resourceRegion(): self
    {
        return self::$known['resource-region'] ??= new self('resource-region');
    }

    public static function availabilityZoneId(): self
    {
        return self::$known['availability-zone-id'] ??= new self('availability-zone-id');
    }

    public static function accountId(): self
    {
        return self::$known['account-id'] ??= new self('account-id');
    }

    public static function accountName(): self
    {
        return self::$known['account-name'] ??= new self('account-name');
    }

    public static function instanceFamily(): self
    {
        return self::$known['instance-family'] ??= new self('instance-family');
    }

    public static function instanceType(): self
    {
        return self::$known['instance-type'] ??= new self('instance-type');
    }

    public static function instancePlatform(): self
    {
        return self::$known['instance-platform'] ??= new self('instance-platform');
    }

    public static function reservationArn(): self
    {
        return self::$known['reservation-arn'] ??= new self('reservation-arn');
    }

    public static function reservationId(): self
    {
        return self::$known['reservation-id'] ??= new self('reservation-id');
    }

    public static function reservationType(): self
    {
        return self::$known['reservation-type'] ??= new self('reservation-type');
    }

    public static function reservationCreateTimestamp(): self
    {
        return self::$known['reservation-create-timestamp'] ??= new self('reservation-create-timestamp');
    }

    public static function reservationStartTimestamp(): self
    {
        return self::$known['reservation-start-timestamp'] ??= new self('reservation-start-timestamp');
    }

    public static function reservationEndTimestamp(): self
    {
        return self::$known['reservation-end-timestamp'] ??= new self('reservation-end-timestamp');
    }

    public static function reservationEndDateType(): self
    {
        return self::$known['reservation-end-date-type'] ??= new self('reservation-end-date-type');
    }

    public static function tenancy(): self
    {
        return self::$known['tenancy'] ??= new self('tenancy');
    }

    public static function reservationState(): self
    {
        return self::$known['reservation-state'] ??= new self('reservation-state');
    }

    public static function reservationInstanceMatchCriteria(): self
    {
        return self::$known['reservation-instance-match-criteria'] ??= new self('reservation-instance-match-criteria');
    }

    public static function reservationUnusedFinancialOwner(): self
    {
        return self::$known['reservation-unused-financial-owner'] ??= new self('reservation-unused-financial-owner');
    }

    /**
     * Create an instance from a string value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param string $value
     * @return self
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'resource-region' => self::$known['resource-region'] ??= new self('resource-region'),
            'availability-zone-id' => self::$known['availability-zone-id'] ??= new self('availability-zone-id'),
            'account-id' => self::$known['account-id'] ??= new self('account-id'),
            'account-name' => self::$known['account-name'] ??= new self('account-name'),
            'instance-family' => self::$known['instance-family'] ??= new self('instance-family'),
            'instance-type' => self::$known['instance-type'] ??= new self('instance-type'),
            'instance-platform' => self::$known['instance-platform'] ??= new self('instance-platform'),
            'reservation-arn' => self::$known['reservation-arn'] ??= new self('reservation-arn'),
            'reservation-id' => self::$known['reservation-id'] ??= new self('reservation-id'),
            'reservation-type' => self::$known['reservation-type'] ??= new self('reservation-type'),
            'reservation-create-timestamp' => self::$known['reservation-create-timestamp'] ??= new self('reservation-create-timestamp'),
            'reservation-start-timestamp' => self::$known['reservation-start-timestamp'] ??= new self('reservation-start-timestamp'),
            'reservation-end-timestamp' => self::$known['reservation-end-timestamp'] ??= new self('reservation-end-timestamp'),
            'reservation-end-date-type' => self::$known['reservation-end-date-type'] ??= new self('reservation-end-date-type'),
            'tenancy' => self::$known['tenancy'] ??= new self('tenancy'),
            'reservation-state' => self::$known['reservation-state'] ??= new self('reservation-state'),
            'reservation-instance-match-criteria' => self::$known['reservation-instance-match-criteria'] ??= new self('reservation-instance-match-criteria'),
            'reservation-unused-financial-owner' => self::$known['reservation-unused-financial-owner'] ??= new self('reservation-unused-financial-owner'),
            default => new self($value),
        };
    }

    /**
     * Returns all known enum values.
     *
     * @return list<self>
     */
    public static function cases(): array
    {
        return [self::resourceRegion(), self::availabilityZoneId(), self::accountId(), self::accountName(), self::instanceFamily(), self::instanceType(), self::instancePlatform(), self::reservationArn(), self::reservationId(), self::reservationType(), self::reservationCreateTimestamp(), self::reservationStartTimestamp(), self::reservationEndTimestamp(), self::reservationEndDateType(), self::tenancy(), self::reservationState(), self::reservationInstanceMatchCriteria(), self::reservationUnusedFinancialOwner()];
    }

    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::filterByDimension();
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
        $serializer->serializeString(self::schema(), $this->value, $idx);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
