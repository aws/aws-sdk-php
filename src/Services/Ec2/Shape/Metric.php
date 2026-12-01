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

final class Metric implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#Metric';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function reservationTotalCapacityHrsVcpu(): self
    {
        return self::$known['reservation-total-capacity-hrs-vcpu'] ??= new self('reservation-total-capacity-hrs-vcpu');
    }

    public static function reservationTotalCapacityHrsInst(): self
    {
        return self::$known['reservation-total-capacity-hrs-inst'] ??= new self('reservation-total-capacity-hrs-inst');
    }

    public static function reservationMaxSizeVcpu(): self
    {
        return self::$known['reservation-max-size-vcpu'] ??= new self('reservation-max-size-vcpu');
    }

    public static function reservationMaxSizeInst(): self
    {
        return self::$known['reservation-max-size-inst'] ??= new self('reservation-max-size-inst');
    }

    public static function reservationMinSizeVcpu(): self
    {
        return self::$known['reservation-min-size-vcpu'] ??= new self('reservation-min-size-vcpu');
    }

    public static function reservationMinSizeInst(): self
    {
        return self::$known['reservation-min-size-inst'] ??= new self('reservation-min-size-inst');
    }

    public static function reservationUnusedTotalCapacityHrsVcpu(): self
    {
        return self::$known['reservation-unused-total-capacity-hrs-vcpu'] ??= new self('reservation-unused-total-capacity-hrs-vcpu');
    }

    public static function reservationUnusedTotalCapacityHrsInst(): self
    {
        return self::$known['reservation-unused-total-capacity-hrs-inst'] ??= new self('reservation-unused-total-capacity-hrs-inst');
    }

    public static function reservationUnusedTotalEstimatedCost(): self
    {
        return self::$known['reservation-unused-total-estimated-cost'] ??= new self('reservation-unused-total-estimated-cost');
    }

    public static function reservationMaxUnusedSizeVcpu(): self
    {
        return self::$known['reservation-max-unused-size-vcpu'] ??= new self('reservation-max-unused-size-vcpu');
    }

    public static function reservationMaxUnusedSizeInst(): self
    {
        return self::$known['reservation-max-unused-size-inst'] ??= new self('reservation-max-unused-size-inst');
    }

    public static function reservationMinUnusedSizeVcpu(): self
    {
        return self::$known['reservation-min-unused-size-vcpu'] ??= new self('reservation-min-unused-size-vcpu');
    }

    public static function reservationMinUnusedSizeInst(): self
    {
        return self::$known['reservation-min-unused-size-inst'] ??= new self('reservation-min-unused-size-inst');
    }

    public static function reservationMaxUtilization(): self
    {
        return self::$known['reservation-max-utilization'] ??= new self('reservation-max-utilization');
    }

    public static function reservationMinUtilization(): self
    {
        return self::$known['reservation-min-utilization'] ??= new self('reservation-min-utilization');
    }

    public static function reservationAvgUtilizationVcpu(): self
    {
        return self::$known['reservation-avg-utilization-vcpu'] ??= new self('reservation-avg-utilization-vcpu');
    }

    public static function reservationAvgUtilizationInst(): self
    {
        return self::$known['reservation-avg-utilization-inst'] ??= new self('reservation-avg-utilization-inst');
    }

    public static function reservationTotalCount(): self
    {
        return self::$known['reservation-total-count'] ??= new self('reservation-total-count');
    }

    public static function reservationTotalEstimatedCost(): self
    {
        return self::$known['reservation-total-estimated-cost'] ??= new self('reservation-total-estimated-cost');
    }

    public static function reservationAvgFutureSizeVcpu(): self
    {
        return self::$known['reservation-avg-future-size-vcpu'] ??= new self('reservation-avg-future-size-vcpu');
    }

    public static function reservationAvgFutureSizeInst(): self
    {
        return self::$known['reservation-avg-future-size-inst'] ??= new self('reservation-avg-future-size-inst');
    }

    public static function reservationMinFutureSizeVcpu(): self
    {
        return self::$known['reservation-min-future-size-vcpu'] ??= new self('reservation-min-future-size-vcpu');
    }

    public static function reservationMinFutureSizeInst(): self
    {
        return self::$known['reservation-min-future-size-inst'] ??= new self('reservation-min-future-size-inst');
    }

    public static function reservationMaxFutureSizeVcpu(): self
    {
        return self::$known['reservation-max-future-size-vcpu'] ??= new self('reservation-max-future-size-vcpu');
    }

    public static function reservationMaxFutureSizeInst(): self
    {
        return self::$known['reservation-max-future-size-inst'] ??= new self('reservation-max-future-size-inst');
    }

    public static function reservationAvgCommittedSizeVcpu(): self
    {
        return self::$known['reservation-avg-committed-size-vcpu'] ??= new self('reservation-avg-committed-size-vcpu');
    }

    public static function reservationAvgCommittedSizeInst(): self
    {
        return self::$known['reservation-avg-committed-size-inst'] ??= new self('reservation-avg-committed-size-inst');
    }

    public static function reservationMaxCommittedSizeVcpu(): self
    {
        return self::$known['reservation-max-committed-size-vcpu'] ??= new self('reservation-max-committed-size-vcpu');
    }

    public static function reservationMaxCommittedSizeInst(): self
    {
        return self::$known['reservation-max-committed-size-inst'] ??= new self('reservation-max-committed-size-inst');
    }

    public static function reservationMinCommittedSizeVcpu(): self
    {
        return self::$known['reservation-min-committed-size-vcpu'] ??= new self('reservation-min-committed-size-vcpu');
    }

    public static function reservationMinCommittedSizeInst(): self
    {
        return self::$known['reservation-min-committed-size-inst'] ??= new self('reservation-min-committed-size-inst');
    }

    public static function reservedTotalUsageHrsVcpu(): self
    {
        return self::$known['reserved-total-usage-hrs-vcpu'] ??= new self('reserved-total-usage-hrs-vcpu');
    }

    public static function reservedTotalUsageHrsInst(): self
    {
        return self::$known['reserved-total-usage-hrs-inst'] ??= new self('reserved-total-usage-hrs-inst');
    }

    public static function reservedTotalEstimatedCost(): self
    {
        return self::$known['reserved-total-estimated-cost'] ??= new self('reserved-total-estimated-cost');
    }

    public static function unreservedTotalUsageHrsVcpu(): self
    {
        return self::$known['unreserved-total-usage-hrs-vcpu'] ??= new self('unreserved-total-usage-hrs-vcpu');
    }

    public static function unreservedTotalUsageHrsInst(): self
    {
        return self::$known['unreserved-total-usage-hrs-inst'] ??= new self('unreserved-total-usage-hrs-inst');
    }

    public static function unreservedTotalEstimatedCost(): self
    {
        return self::$known['unreserved-total-estimated-cost'] ??= new self('unreserved-total-estimated-cost');
    }

    public static function spotTotalUsageHrsVcpu(): self
    {
        return self::$known['spot-total-usage-hrs-vcpu'] ??= new self('spot-total-usage-hrs-vcpu');
    }

    public static function spotTotalUsageHrsInst(): self
    {
        return self::$known['spot-total-usage-hrs-inst'] ??= new self('spot-total-usage-hrs-inst');
    }

    public static function spotTotalEstimatedCost(): self
    {
        return self::$known['spot-total-estimated-cost'] ??= new self('spot-total-estimated-cost');
    }

    public static function spotAvgRunTimeBeforeInterruptionInst(): self
    {
        return self::$known['spot-avg-run-time-before-interruption-inst'] ??= new self('spot-avg-run-time-before-interruption-inst');
    }

    public static function spotMaxRunTimeBeforeInterruptionInst(): self
    {
        return self::$known['spot-max-run-time-before-interruption-inst'] ??= new self('spot-max-run-time-before-interruption-inst');
    }

    public static function spotMinRunTimeBeforeInterruptionInst(): self
    {
        return self::$known['spot-min-run-time-before-interruption-inst'] ??= new self('spot-min-run-time-before-interruption-inst');
    }

    public static function spotTotalInterruptionsInst(): self
    {
        return self::$known['spot-total-interruptions-inst'] ??= new self('spot-total-interruptions-inst');
    }

    public static function spotTotalInterruptionsVcpu(): self
    {
        return self::$known['spot-total-interruptions-vcpu'] ??= new self('spot-total-interruptions-vcpu');
    }

    public static function spotTotalCountInst(): self
    {
        return self::$known['spot-total-count-inst'] ??= new self('spot-total-count-inst');
    }

    public static function spotTotalCountVcpu(): self
    {
        return self::$known['spot-total-count-vcpu'] ??= new self('spot-total-count-vcpu');
    }

    public static function spotInterruptionRateInst(): self
    {
        return self::$known['spot-interruption-rate-inst'] ??= new self('spot-interruption-rate-inst');
    }

    public static function spotInterruptionRateVcpu(): self
    {
        return self::$known['spot-interruption-rate-vcpu'] ??= new self('spot-interruption-rate-vcpu');
    }

    public static function capacityTotalRequestedVcpu(): self
    {
        return self::$known['capacity-total-requested-vcpu'] ??= new self('capacity-total-requested-vcpu');
    }

    public static function capacityTotalFulfilledVcpu(): self
    {
        return self::$known['capacity-total-fulfilled-vcpu'] ??= new self('capacity-total-fulfilled-vcpu');
    }

    public static function spotCapacityTotalRequestedVcpu(): self
    {
        return self::$known['spot-capacity-total-requested-vcpu'] ??= new self('spot-capacity-total-requested-vcpu');
    }

    public static function spotCapacityTotalFulfilledVcpu(): self
    {
        return self::$known['spot-capacity-total-fulfilled-vcpu'] ??= new self('spot-capacity-total-fulfilled-vcpu');
    }

    public static function capacityRequestFulfillmentRate(): self
    {
        return self::$known['capacity-request-fulfillment-rate'] ??= new self('capacity-request-fulfillment-rate');
    }

    public static function avgInstAzCountPerRequestedVcpu(): self
    {
        return self::$known['avg-inst-az-count-per-requested-vcpu'] ??= new self('avg-inst-az-count-per-requested-vcpu');
    }

    public static function instAzFulfillmentRate(): self
    {
        return self::$known['inst-az-fulfillment-rate'] ??= new self('inst-az-fulfillment-rate');
    }

    public static function spotCapacityRequestFulfillmentRate(): self
    {
        return self::$known['spot-capacity-request-fulfillment-rate'] ??= new self('spot-capacity-request-fulfillment-rate');
    }

    public static function spotAvgInstAzCountPerRequestedVcpu(): self
    {
        return self::$known['spot-avg-inst-az-count-per-requested-vcpu'] ??= new self('spot-avg-inst-az-count-per-requested-vcpu');
    }

    public static function spotInstAzFulfillmentRate(): self
    {
        return self::$known['spot-inst-az-fulfillment-rate'] ??= new self('spot-inst-az-fulfillment-rate');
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
            'reservation-total-capacity-hrs-vcpu' => self::$known['reservation-total-capacity-hrs-vcpu'] ??= new self('reservation-total-capacity-hrs-vcpu'),
            'reservation-total-capacity-hrs-inst' => self::$known['reservation-total-capacity-hrs-inst'] ??= new self('reservation-total-capacity-hrs-inst'),
            'reservation-max-size-vcpu' => self::$known['reservation-max-size-vcpu'] ??= new self('reservation-max-size-vcpu'),
            'reservation-max-size-inst' => self::$known['reservation-max-size-inst'] ??= new self('reservation-max-size-inst'),
            'reservation-min-size-vcpu' => self::$known['reservation-min-size-vcpu'] ??= new self('reservation-min-size-vcpu'),
            'reservation-min-size-inst' => self::$known['reservation-min-size-inst'] ??= new self('reservation-min-size-inst'),
            'reservation-unused-total-capacity-hrs-vcpu' => self::$known['reservation-unused-total-capacity-hrs-vcpu'] ??= new self('reservation-unused-total-capacity-hrs-vcpu'),
            'reservation-unused-total-capacity-hrs-inst' => self::$known['reservation-unused-total-capacity-hrs-inst'] ??= new self('reservation-unused-total-capacity-hrs-inst'),
            'reservation-unused-total-estimated-cost' => self::$known['reservation-unused-total-estimated-cost'] ??= new self('reservation-unused-total-estimated-cost'),
            'reservation-max-unused-size-vcpu' => self::$known['reservation-max-unused-size-vcpu'] ??= new self('reservation-max-unused-size-vcpu'),
            'reservation-max-unused-size-inst' => self::$known['reservation-max-unused-size-inst'] ??= new self('reservation-max-unused-size-inst'),
            'reservation-min-unused-size-vcpu' => self::$known['reservation-min-unused-size-vcpu'] ??= new self('reservation-min-unused-size-vcpu'),
            'reservation-min-unused-size-inst' => self::$known['reservation-min-unused-size-inst'] ??= new self('reservation-min-unused-size-inst'),
            'reservation-max-utilization' => self::$known['reservation-max-utilization'] ??= new self('reservation-max-utilization'),
            'reservation-min-utilization' => self::$known['reservation-min-utilization'] ??= new self('reservation-min-utilization'),
            'reservation-avg-utilization-vcpu' => self::$known['reservation-avg-utilization-vcpu'] ??= new self('reservation-avg-utilization-vcpu'),
            'reservation-avg-utilization-inst' => self::$known['reservation-avg-utilization-inst'] ??= new self('reservation-avg-utilization-inst'),
            'reservation-total-count' => self::$known['reservation-total-count'] ??= new self('reservation-total-count'),
            'reservation-total-estimated-cost' => self::$known['reservation-total-estimated-cost'] ??= new self('reservation-total-estimated-cost'),
            'reservation-avg-future-size-vcpu' => self::$known['reservation-avg-future-size-vcpu'] ??= new self('reservation-avg-future-size-vcpu'),
            'reservation-avg-future-size-inst' => self::$known['reservation-avg-future-size-inst'] ??= new self('reservation-avg-future-size-inst'),
            'reservation-min-future-size-vcpu' => self::$known['reservation-min-future-size-vcpu'] ??= new self('reservation-min-future-size-vcpu'),
            'reservation-min-future-size-inst' => self::$known['reservation-min-future-size-inst'] ??= new self('reservation-min-future-size-inst'),
            'reservation-max-future-size-vcpu' => self::$known['reservation-max-future-size-vcpu'] ??= new self('reservation-max-future-size-vcpu'),
            'reservation-max-future-size-inst' => self::$known['reservation-max-future-size-inst'] ??= new self('reservation-max-future-size-inst'),
            'reservation-avg-committed-size-vcpu' => self::$known['reservation-avg-committed-size-vcpu'] ??= new self('reservation-avg-committed-size-vcpu'),
            'reservation-avg-committed-size-inst' => self::$known['reservation-avg-committed-size-inst'] ??= new self('reservation-avg-committed-size-inst'),
            'reservation-max-committed-size-vcpu' => self::$known['reservation-max-committed-size-vcpu'] ??= new self('reservation-max-committed-size-vcpu'),
            'reservation-max-committed-size-inst' => self::$known['reservation-max-committed-size-inst'] ??= new self('reservation-max-committed-size-inst'),
            'reservation-min-committed-size-vcpu' => self::$known['reservation-min-committed-size-vcpu'] ??= new self('reservation-min-committed-size-vcpu'),
            'reservation-min-committed-size-inst' => self::$known['reservation-min-committed-size-inst'] ??= new self('reservation-min-committed-size-inst'),
            'reserved-total-usage-hrs-vcpu' => self::$known['reserved-total-usage-hrs-vcpu'] ??= new self('reserved-total-usage-hrs-vcpu'),
            'reserved-total-usage-hrs-inst' => self::$known['reserved-total-usage-hrs-inst'] ??= new self('reserved-total-usage-hrs-inst'),
            'reserved-total-estimated-cost' => self::$known['reserved-total-estimated-cost'] ??= new self('reserved-total-estimated-cost'),
            'unreserved-total-usage-hrs-vcpu' => self::$known['unreserved-total-usage-hrs-vcpu'] ??= new self('unreserved-total-usage-hrs-vcpu'),
            'unreserved-total-usage-hrs-inst' => self::$known['unreserved-total-usage-hrs-inst'] ??= new self('unreserved-total-usage-hrs-inst'),
            'unreserved-total-estimated-cost' => self::$known['unreserved-total-estimated-cost'] ??= new self('unreserved-total-estimated-cost'),
            'spot-total-usage-hrs-vcpu' => self::$known['spot-total-usage-hrs-vcpu'] ??= new self('spot-total-usage-hrs-vcpu'),
            'spot-total-usage-hrs-inst' => self::$known['spot-total-usage-hrs-inst'] ??= new self('spot-total-usage-hrs-inst'),
            'spot-total-estimated-cost' => self::$known['spot-total-estimated-cost'] ??= new self('spot-total-estimated-cost'),
            'spot-avg-run-time-before-interruption-inst' => self::$known['spot-avg-run-time-before-interruption-inst'] ??= new self('spot-avg-run-time-before-interruption-inst'),
            'spot-max-run-time-before-interruption-inst' => self::$known['spot-max-run-time-before-interruption-inst'] ??= new self('spot-max-run-time-before-interruption-inst'),
            'spot-min-run-time-before-interruption-inst' => self::$known['spot-min-run-time-before-interruption-inst'] ??= new self('spot-min-run-time-before-interruption-inst'),
            'spot-total-interruptions-inst' => self::$known['spot-total-interruptions-inst'] ??= new self('spot-total-interruptions-inst'),
            'spot-total-interruptions-vcpu' => self::$known['spot-total-interruptions-vcpu'] ??= new self('spot-total-interruptions-vcpu'),
            'spot-total-count-inst' => self::$known['spot-total-count-inst'] ??= new self('spot-total-count-inst'),
            'spot-total-count-vcpu' => self::$known['spot-total-count-vcpu'] ??= new self('spot-total-count-vcpu'),
            'spot-interruption-rate-inst' => self::$known['spot-interruption-rate-inst'] ??= new self('spot-interruption-rate-inst'),
            'spot-interruption-rate-vcpu' => self::$known['spot-interruption-rate-vcpu'] ??= new self('spot-interruption-rate-vcpu'),
            'capacity-total-requested-vcpu' => self::$known['capacity-total-requested-vcpu'] ??= new self('capacity-total-requested-vcpu'),
            'capacity-total-fulfilled-vcpu' => self::$known['capacity-total-fulfilled-vcpu'] ??= new self('capacity-total-fulfilled-vcpu'),
            'spot-capacity-total-requested-vcpu' => self::$known['spot-capacity-total-requested-vcpu'] ??= new self('spot-capacity-total-requested-vcpu'),
            'spot-capacity-total-fulfilled-vcpu' => self::$known['spot-capacity-total-fulfilled-vcpu'] ??= new self('spot-capacity-total-fulfilled-vcpu'),
            'capacity-request-fulfillment-rate' => self::$known['capacity-request-fulfillment-rate'] ??= new self('capacity-request-fulfillment-rate'),
            'avg-inst-az-count-per-requested-vcpu' => self::$known['avg-inst-az-count-per-requested-vcpu'] ??= new self('avg-inst-az-count-per-requested-vcpu'),
            'inst-az-fulfillment-rate' => self::$known['inst-az-fulfillment-rate'] ??= new self('inst-az-fulfillment-rate'),
            'spot-capacity-request-fulfillment-rate' => self::$known['spot-capacity-request-fulfillment-rate'] ??= new self('spot-capacity-request-fulfillment-rate'),
            'spot-avg-inst-az-count-per-requested-vcpu' => self::$known['spot-avg-inst-az-count-per-requested-vcpu'] ??= new self('spot-avg-inst-az-count-per-requested-vcpu'),
            'spot-inst-az-fulfillment-rate' => self::$known['spot-inst-az-fulfillment-rate'] ??= new self('spot-inst-az-fulfillment-rate'),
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
        return [self::reservationTotalCapacityHrsVcpu(), self::reservationTotalCapacityHrsInst(), self::reservationMaxSizeVcpu(), self::reservationMaxSizeInst(), self::reservationMinSizeVcpu(), self::reservationMinSizeInst(), self::reservationUnusedTotalCapacityHrsVcpu(), self::reservationUnusedTotalCapacityHrsInst(), self::reservationUnusedTotalEstimatedCost(), self::reservationMaxUnusedSizeVcpu(), self::reservationMaxUnusedSizeInst(), self::reservationMinUnusedSizeVcpu(), self::reservationMinUnusedSizeInst(), self::reservationMaxUtilization(), self::reservationMinUtilization(), self::reservationAvgUtilizationVcpu(), self::reservationAvgUtilizationInst(), self::reservationTotalCount(), self::reservationTotalEstimatedCost(), self::reservationAvgFutureSizeVcpu(), self::reservationAvgFutureSizeInst(), self::reservationMinFutureSizeVcpu(), self::reservationMinFutureSizeInst(), self::reservationMaxFutureSizeVcpu(), self::reservationMaxFutureSizeInst(), self::reservationAvgCommittedSizeVcpu(), self::reservationAvgCommittedSizeInst(), self::reservationMaxCommittedSizeVcpu(), self::reservationMaxCommittedSizeInst(), self::reservationMinCommittedSizeVcpu(), self::reservationMinCommittedSizeInst(), self::reservedTotalUsageHrsVcpu(), self::reservedTotalUsageHrsInst(), self::reservedTotalEstimatedCost(), self::unreservedTotalUsageHrsVcpu(), self::unreservedTotalUsageHrsInst(), self::unreservedTotalEstimatedCost(), self::spotTotalUsageHrsVcpu(), self::spotTotalUsageHrsInst(), self::spotTotalEstimatedCost(), self::spotAvgRunTimeBeforeInterruptionInst(), self::spotMaxRunTimeBeforeInterruptionInst(), self::spotMinRunTimeBeforeInterruptionInst(), self::spotTotalInterruptionsInst(), self::spotTotalInterruptionsVcpu(), self::spotTotalCountInst(), self::spotTotalCountVcpu(), self::spotInterruptionRateInst(), self::spotInterruptionRateVcpu(), self::capacityTotalRequestedVcpu(), self::capacityTotalFulfilledVcpu(), self::spotCapacityTotalRequestedVcpu(), self::spotCapacityTotalFulfilledVcpu(), self::capacityRequestFulfillmentRate(), self::avgInstAzCountPerRequestedVcpu(), self::instAzFulfillmentRate(), self::spotCapacityRequestFulfillmentRate(), self::spotAvgInstAzCountPerRequestedVcpu(), self::spotInstAzFulfillmentRate()];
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
        return Schemas::metric();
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
