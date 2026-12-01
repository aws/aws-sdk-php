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
 * The attributes for the instance types. When you specify instance attributes, Amazon EC2 will identify instance types
 * with these attributes. You must specify VCpuCount and MemoryMiB. All other attributes are optional. Any unspecified
 * optional attribute is set to its default. When you specify multiple attributes, you get instance types that satisfy
 * all of the specified attributes. If you specify multiple values for an attribute, you get instance types that satisfy
 * any of the specified values. To limit the list of instance types from which Amazon EC2 can identify matching instance
 * types, you can use one of the following parameters, but not both in the same request: AllowedInstanceTypes - The
 * instance types to include in the list. All other instance types are ignored, even if they match your specified
 * attributes. ExcludedInstanceTypes - The instance types to exclude from the list, even if they match your specified
 * attributes. If you specify InstanceRequirements, you can't specify InstanceType. Attribute-based instance type
 * selection is only supported when using Auto Scaling groups, EC2 Fleet, and Spot Fleet to launch instances. If you
 * plan to use the launch template in the launch instance wizard, or with the RunInstances API or AWS::EC2::Instance
 * Amazon Web Services CloudFormation resource, you can't specify InstanceRequirements. For more information, see
 * Specify attributes for instance type selection for EC2 Fleet or Spot Fleet and Spot placement score in the Amazon EC2
 * User Guide.
 */
final class InstanceRequirementsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceRequirementsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_V_CPU_COUNT;
    private static Schema $SCHEMA_MEMORY_MI_B;
    private static Schema $SCHEMA_CPU_MANUFACTURERS;
    private static Schema $SCHEMA_MEMORY_GI_B_PER_V_CPU;
    private static Schema $SCHEMA_EXCLUDED_INSTANCE_TYPES;
    private static Schema $SCHEMA_INSTANCE_GENERATIONS;
    private static Schema $SCHEMA_SPOT_MAX_PRICE_PERCENTAGE_OVER_LOWEST_PRICE;
    private static Schema $SCHEMA_ON_DEMAND_MAX_PRICE_PERCENTAGE_OVER_LOWEST_PRICE;
    private static Schema $SCHEMA_BARE_METAL;
    private static Schema $SCHEMA_BURSTABLE_PERFORMANCE;
    private static Schema $SCHEMA_REQUIRE_HIBERNATE_SUPPORT;
    private static Schema $SCHEMA_NETWORK_INTERFACE_COUNT;
    private static Schema $SCHEMA_LOCAL_STORAGE;
    private static Schema $SCHEMA_LOCAL_STORAGE_TYPES;
    private static Schema $SCHEMA_TOTAL_LOCAL_STORAGE_GB;
    private static Schema $SCHEMA_BASELINE_EBS_BANDWIDTH_MBPS;
    private static Schema $SCHEMA_ACCELERATOR_TYPES;
    private static Schema $SCHEMA_ACCELERATOR_COUNT;
    private static Schema $SCHEMA_ACCELERATOR_MANUFACTURERS;
    private static Schema $SCHEMA_ACCELERATOR_NAMES;
    private static Schema $SCHEMA_ACCELERATOR_TOTAL_MEMORY_MI_B;
    private static Schema $SCHEMA_NETWORK_BANDWIDTH_GBPS;
    private static Schema $SCHEMA_ALLOWED_INSTANCE_TYPES;
    private static Schema $SCHEMA_MAX_SPOT_PRICE_AS_PERCENTAGE_OF_OPTIMAL_ON_DEMAND_PRICE;
    private static Schema $SCHEMA_BASELINE_PERFORMANCE_FACTORS;
    private static Schema $SCHEMA_REQUIRE_ENCRYPTION_IN_TRANSIT;

    public readonly ?BareMetal $bareMetal;
    public readonly ?BurstablePerformance $burstablePerformance;
    public readonly ?LocalStorage $localStorage;

    /**
     * @param ?VCpuCountRangeRequest $vCpuCount The minimum and maximum number of vCPUs.
     * @param ?MemoryMiBRequest $memoryMiB The minimum and maximum amount of memory, in MiB.
     * @param list<\Aws\Services\Ec2\Shape\CpuManufacturer>|null $cpuManufacturers
     * @param ?MemoryGiBPerVCpuRequest $memoryGiBPerVCpu The minimum and maximum amount of memory per vCPU, in GiB. Default:
     *        No minimum or maximum limits
     * @param list<string>|null $excludedInstanceTypes
     * @param list<\Aws\Services\Ec2\Shape\InstanceGeneration>|null $instanceGenerations
     * @param ?int $spotMaxPricePercentageOverLowestPrice [Price protection] The price protection threshold for Spot
     *        Instances, as a percentage higher than an identified Spot price. The identified Spot price is the Spot price
     * of the
     *        lowest priced current generation C, M, or R instance type with your specified attributes. If no current
     * generation C,
     *        M, or R instance type matches your attributes, then the identified Spot price is from the lowest priced
     * current
     *        generation instance types, and failing that, from the lowest priced previous generation instance types that
     * match
     *        your attributes. When Amazon EC2 selects instance types with your attributes, it will exclude instance types
     * whose
     *        Spot price exceeds your specified threshold. The parameter accepts an integer, which Amazon EC2 interprets as
     * a
     *        percentage. If you set TargetCapacityUnitType to vcpu or memory-mib, the price protection threshold is applied
     * based
     *        on the per-vCPU or per-memory price instead of the per-instance price. This parameter is not supported for
     *        GetSpotPlacementScores and GetInstanceTypesFromInstanceRequirements. Only one of
     *        SpotMaxPricePercentageOverLowestPrice or MaxSpotPriceAsPercentageOfOptimalOnDemandPrice can be specified. If
     * you
     *        don't specify either, Amazon EC2 will automatically apply optimal price protection to consistently select from
     * a wide
     *        range of instance types. To indicate no price protection threshold for Spot Instances, meaning you want to
     * consider
     *        all instance types that match your attributes, include one of these parameters and specify a high value, such
     * as
     *        999999. Default: 100
     * @param ?int $onDemandMaxPricePercentageOverLowestPrice [Price protection] The price protection threshold for
     *        On-Demand Instances, as a percentage higher than an identified On-Demand price. The identified On-Demand price
     * is the
     *        price of the lowest priced current generation C, M, or R instance type with your specified attributes. When
     * Amazon
     *        EC2 selects instance types with your attributes, it will exclude instance types whose price exceeds your
     * specified
     *        threshold. The parameter accepts an integer, which Amazon EC2 interprets as a percentage. To indicate no price
     *        protection threshold, specify a high value, such as 999999. This parameter is not supported for
     *        GetSpotPlacementScores and GetInstanceTypesFromInstanceRequirements. If you set TargetCapacityUnitType to vcpu
     * or
     *        memory-mib, the price protection threshold is applied based on the per-vCPU or per-memory price instead of the
     *        per-instance price. Default: 20
     * @param ?BareMetal $bareMetal Indicates whether bare metal instance types must be included, excluded, or required. To
     *        include bare metal instance types, specify included. To require only bare metal instance types, specify
     * required. To
     *        exclude bare metal instance types, specify excluded. Default: excluded
     * @param ?BurstablePerformance $burstablePerformance Indicates whether burstable performance T instance types are
     *        included, excluded, or required. For more information, see Burstable performance instances. To include
     * burstable
     *        performance instance types, specify included. To require only burstable performance instance types, specify
     * required.
     *        To exclude burstable performance instance types, specify excluded. Default: excluded
     * @param ?bool $requireHibernateSupport Indicates whether instance types must support hibernation for On-Demand
     *        Instances. This parameter is not supported for GetSpotPlacementScores. Default: false
     * @param ?NetworkInterfaceCountRequest $networkInterfaceCount The minimum and maximum number of network interfaces.
     *        Default: No minimum or maximum limits
     * @param ?LocalStorage $localStorage Indicates whether instance types with instance store volumes are included,
     *        excluded, or required. For more information, Amazon EC2 instance store in the Amazon EC2 User Guide. To
     * include
     *        instance types with instance store volumes, specify included. To require only instance types with instance
     * store
     *        volumes, specify required. To exclude instance types with instance store volumes, specify excluded. Default:
     * included
     * @param list<\Aws\Services\Ec2\Shape\LocalStorageType>|null $localStorageTypes
     * @param ?TotalLocalStorageGBRequest $totalLocalStorageGB The minimum and maximum amount of total local storage, in GB.
     *        Default: No minimum or maximum limits
     * @param ?BaselineEbsBandwidthMbpsRequest $baselineEbsBandwidthMbps The minimum and maximum baseline bandwidth to
     *        Amazon EBS, in Mbps. For more information, see Amazon EBS–optimized instances in the Amazon EC2 User Guide.
     *        Default: No minimum or maximum limits
     * @param list<\Aws\Services\Ec2\Shape\AcceleratorType>|null $acceleratorTypes
     * @param ?AcceleratorCountRequest $acceleratorCount The minimum and maximum number of accelerators (GPUs, FPGAs, or
     *        Amazon Web Services Inferentia chips) on an instance. To exclude accelerator-enabled instance types, set Max
     * to 0.
     *        Default: No minimum or maximum limits
     * @param list<\Aws\Services\Ec2\Shape\AcceleratorManufacturer>|null $acceleratorManufacturers
     * @param list<\Aws\Services\Ec2\Shape\AcceleratorName>|null $acceleratorNames
     * @param ?AcceleratorTotalMemoryMiBRequest $acceleratorTotalMemoryMiB The minimum and maximum amount of total
     *        accelerator memory, in MiB. Default: No minimum or maximum limits
     * @param ?NetworkBandwidthGbpsRequest $networkBandwidthGbps The minimum and maximum amount of baseline network
     *        bandwidth, in gigabits per second (Gbps). For more information, see Amazon EC2 instance network bandwidth in
     * the
     *        Amazon EC2 User Guide. Default: No minimum or maximum limits
     * @param list<string>|null $allowedInstanceTypes
     * @param ?int $maxSpotPriceAsPercentageOfOptimalOnDemandPrice [Price protection] The price protection threshold for
     *        Spot Instances, as a percentage of an identified On-Demand price. The identified On-Demand price is the price
     * of the
     *        lowest priced current generation C, M, or R instance type with your specified attributes. If no current
     * generation C,
     *        M, or R instance type matches your attributes, then the identified price is from the lowest priced current
     * generation
     *        instance types, and failing that, from the lowest priced previous generation instance types that match your
     *        attributes. When Amazon EC2 selects instance types with your attributes, it will exclude instance types whose
     * price
     *        exceeds your specified threshold. The parameter accepts an integer, which Amazon EC2 interprets as a
     * percentage. If
     *        you set TargetCapacityUnitType to vcpu or memory-mib, the price protection threshold is based on the per vCPU
     * or per
     *        memory price instead of the per instance price. Only one of SpotMaxPricePercentageOverLowestPrice or
     *        MaxSpotPriceAsPercentageOfOptimalOnDemandPrice can be specified. If you don't specify either, Amazon EC2 will
     *        automatically apply optimal price protection to consistently select from a wide range of instance types. To
     * indicate
     *        no price protection threshold for Spot Instances, meaning you want to consider all instance types that match
     * your
     *        attributes, include one of these parameters and specify a high value, such as 999999.
     * @param ?BaselinePerformanceFactorsRequest $baselinePerformanceFactors The baseline performance to consider, using an
     *        instance family as a baseline reference. The instance family establishes the lowest acceptable level of
     * performance.
     *        Amazon EC2 uses this baseline to guide instance type selection, but there is no guarantee that the selected
     * instance
     *        types will always exceed the baseline for every application. Currently, this parameter only supports CPU
     * performance
     *        as a baseline performance factor. For more information, see Performance protection in the Amazon EC2 User
     * Guide.
     * @param ?bool $requireEncryptionInTransit Specifies whether instance types must support encrypting in-transit traffic
     *        between instances. For more information, including the supported instance types, see Encryption in transit in
     * the
     *        Amazon EC2 User Guide. Default: false
     */
    public function __construct(
        public readonly ?VCpuCountRangeRequest $vCpuCount = null,
        public readonly ?MemoryMiBRequest $memoryMiB = null,
        public readonly ?array $cpuManufacturers = null,
        public readonly ?MemoryGiBPerVCpuRequest $memoryGiBPerVCpu = null,
        public readonly ?array $excludedInstanceTypes = null,
        public readonly ?array $instanceGenerations = null,
        public readonly ?int $spotMaxPricePercentageOverLowestPrice = null,
        public readonly ?int $onDemandMaxPricePercentageOverLowestPrice = null,
        BareMetal|string|null $bareMetal = null,
        BurstablePerformance|string|null $burstablePerformance = null,
        public readonly ?bool $requireHibernateSupport = null,
        public readonly ?NetworkInterfaceCountRequest $networkInterfaceCount = null,
        LocalStorage|string|null $localStorage = null,
        public readonly ?array $localStorageTypes = null,
        public readonly ?TotalLocalStorageGBRequest $totalLocalStorageGB = null,
        public readonly ?BaselineEbsBandwidthMbpsRequest $baselineEbsBandwidthMbps = null,
        public readonly ?array $acceleratorTypes = null,
        public readonly ?AcceleratorCountRequest $acceleratorCount = null,
        public readonly ?array $acceleratorManufacturers = null,
        public readonly ?array $acceleratorNames = null,
        public readonly ?AcceleratorTotalMemoryMiBRequest $acceleratorTotalMemoryMiB = null,
        public readonly ?NetworkBandwidthGbpsRequest $networkBandwidthGbps = null,
        public readonly ?array $allowedInstanceTypes = null,
        public readonly ?int $maxSpotPriceAsPercentageOfOptimalOnDemandPrice = null,
        public readonly ?BaselinePerformanceFactorsRequest $baselinePerformanceFactors = null,
        public readonly ?bool $requireEncryptionInTransit = null
    ) {
        $this->bareMetal = $bareMetal === null || $bareMetal instanceof BareMetal ? $bareMetal : BareMetal::fromValue($bareMetal);
        $this->burstablePerformance = $burstablePerformance === null || $burstablePerformance instanceof BurstablePerformance ? $burstablePerformance : BurstablePerformance::fromValue($burstablePerformance);
        $this->localStorage = $localStorage === null || $localStorage instanceof LocalStorage ? $localStorage : LocalStorage::fromValue($localStorage);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceRequirementsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_V_CPU_COUNT = $m[0];
        self::$SCHEMA_MEMORY_MI_B = $m[1];
        self::$SCHEMA_CPU_MANUFACTURERS = $m[2];
        self::$SCHEMA_MEMORY_GI_B_PER_V_CPU = $m[3];
        self::$SCHEMA_EXCLUDED_INSTANCE_TYPES = $m[4];
        self::$SCHEMA_INSTANCE_GENERATIONS = $m[5];
        self::$SCHEMA_SPOT_MAX_PRICE_PERCENTAGE_OVER_LOWEST_PRICE = $m[6];
        self::$SCHEMA_ON_DEMAND_MAX_PRICE_PERCENTAGE_OVER_LOWEST_PRICE = $m[7];
        self::$SCHEMA_BARE_METAL = $m[8];
        self::$SCHEMA_BURSTABLE_PERFORMANCE = $m[9];
        self::$SCHEMA_REQUIRE_HIBERNATE_SUPPORT = $m[10];
        self::$SCHEMA_NETWORK_INTERFACE_COUNT = $m[11];
        self::$SCHEMA_LOCAL_STORAGE = $m[12];
        self::$SCHEMA_LOCAL_STORAGE_TYPES = $m[13];
        self::$SCHEMA_TOTAL_LOCAL_STORAGE_GB = $m[14];
        self::$SCHEMA_BASELINE_EBS_BANDWIDTH_MBPS = $m[15];
        self::$SCHEMA_ACCELERATOR_TYPES = $m[16];
        self::$SCHEMA_ACCELERATOR_COUNT = $m[17];
        self::$SCHEMA_ACCELERATOR_MANUFACTURERS = $m[18];
        self::$SCHEMA_ACCELERATOR_NAMES = $m[19];
        self::$SCHEMA_ACCELERATOR_TOTAL_MEMORY_MI_B = $m[20];
        self::$SCHEMA_NETWORK_BANDWIDTH_GBPS = $m[21];
        self::$SCHEMA_ALLOWED_INSTANCE_TYPES = $m[22];
        self::$SCHEMA_MAX_SPOT_PRICE_AS_PERCENTAGE_OF_OPTIMAL_ON_DEMAND_PRICE = $m[23];
        self::$SCHEMA_BASELINE_PERFORMANCE_FACTORS = $m[24];
        self::$SCHEMA_REQUIRE_ENCRYPTION_IN_TRANSIT = $m[25];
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
        if (isset($this->vCpuCount)) {
            $serializer->serializeStruct(self::$SCHEMA_V_CPU_COUNT, $this->vCpuCount, 0);
        }
        if (isset($this->memoryMiB)) {
            $serializer->serializeStruct(self::$SCHEMA_MEMORY_MI_B, $this->memoryMiB, 1);
        }
        if (isset($this->cpuManufacturers)) {
            $serializer->serializeList(self::$SCHEMA_CPU_MANUFACTURERS, $this->cpuManufacturers, 2);
        }
        if (isset($this->memoryGiBPerVCpu)) {
            $serializer->serializeStruct(self::$SCHEMA_MEMORY_GI_B_PER_V_CPU, $this->memoryGiBPerVCpu, 3);
        }
        if (isset($this->excludedInstanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_EXCLUDED_INSTANCE_TYPES, $this->excludedInstanceTypes, 4);
        }
        if (isset($this->instanceGenerations)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_GENERATIONS, $this->instanceGenerations, 5);
        }
        if (isset($this->spotMaxPricePercentageOverLowestPrice)) {
            $serializer->serializeInteger(self::$SCHEMA_SPOT_MAX_PRICE_PERCENTAGE_OVER_LOWEST_PRICE, $this->spotMaxPricePercentageOverLowestPrice, 6);
        }
        if (isset($this->onDemandMaxPricePercentageOverLowestPrice)) {
            $serializer->serializeInteger(self::$SCHEMA_ON_DEMAND_MAX_PRICE_PERCENTAGE_OVER_LOWEST_PRICE, $this->onDemandMaxPricePercentageOverLowestPrice, 7);
        }
        if (isset($this->bareMetal)) {
            $serializer->serializeString(self::$SCHEMA_BARE_METAL, $this->bareMetal->value, 8);
        }
        if (isset($this->burstablePerformance)) {
            $serializer->serializeString(self::$SCHEMA_BURSTABLE_PERFORMANCE, $this->burstablePerformance->value, 9);
        }
        if (isset($this->requireHibernateSupport)) {
            $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_HIBERNATE_SUPPORT, $this->requireHibernateSupport, 10);
        }
        if (isset($this->networkInterfaceCount)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_INTERFACE_COUNT, $this->networkInterfaceCount, 11);
        }
        if (isset($this->localStorage)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_STORAGE, $this->localStorage->value, 12);
        }
        if (isset($this->localStorageTypes)) {
            $serializer->serializeList(self::$SCHEMA_LOCAL_STORAGE_TYPES, $this->localStorageTypes, 13);
        }
        if (isset($this->totalLocalStorageGB)) {
            $serializer->serializeStruct(self::$SCHEMA_TOTAL_LOCAL_STORAGE_GB, $this->totalLocalStorageGB, 14);
        }
        if (isset($this->baselineEbsBandwidthMbps)) {
            $serializer->serializeStruct(self::$SCHEMA_BASELINE_EBS_BANDWIDTH_MBPS, $this->baselineEbsBandwidthMbps, 15);
        }
        if (isset($this->acceleratorTypes)) {
            $serializer->serializeList(self::$SCHEMA_ACCELERATOR_TYPES, $this->acceleratorTypes, 16);
        }
        if (isset($this->acceleratorCount)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCELERATOR_COUNT, $this->acceleratorCount, 17);
        }
        if (isset($this->acceleratorManufacturers)) {
            $serializer->serializeList(self::$SCHEMA_ACCELERATOR_MANUFACTURERS, $this->acceleratorManufacturers, 18);
        }
        if (isset($this->acceleratorNames)) {
            $serializer->serializeList(self::$SCHEMA_ACCELERATOR_NAMES, $this->acceleratorNames, 19);
        }
        if (isset($this->acceleratorTotalMemoryMiB)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCELERATOR_TOTAL_MEMORY_MI_B, $this->acceleratorTotalMemoryMiB, 20);
        }
        if (isset($this->networkBandwidthGbps)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_BANDWIDTH_GBPS, $this->networkBandwidthGbps, 21);
        }
        if (isset($this->allowedInstanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_ALLOWED_INSTANCE_TYPES, $this->allowedInstanceTypes, 22);
        }
        if (isset($this->maxSpotPriceAsPercentageOfOptimalOnDemandPrice)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SPOT_PRICE_AS_PERCENTAGE_OF_OPTIMAL_ON_DEMAND_PRICE, $this->maxSpotPriceAsPercentageOfOptimalOnDemandPrice, 23);
        }
        if (isset($this->baselinePerformanceFactors)) {
            $serializer->serializeStruct(self::$SCHEMA_BASELINE_PERFORMANCE_FACTORS, $this->baselinePerformanceFactors, 24);
        }
        if (isset($this->requireEncryptionInTransit)) {
            $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_ENCRYPTION_IN_TRANSIT, $this->requireEncryptionInTransit, 25);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vCpuCount,
            1 => $this->memoryMiB,
            2 => $this->cpuManufacturers,
            3 => $this->memoryGiBPerVCpu,
            4 => $this->excludedInstanceTypes,
            5 => $this->instanceGenerations,
            6 => $this->spotMaxPricePercentageOverLowestPrice,
            7 => $this->onDemandMaxPricePercentageOverLowestPrice,
            8 => $this->bareMetal,
            9 => $this->burstablePerformance,
            10 => $this->requireHibernateSupport,
            11 => $this->networkInterfaceCount,
            12 => $this->localStorage,
            13 => $this->localStorageTypes,
            14 => $this->totalLocalStorageGB,
            15 => $this->baselineEbsBandwidthMbps,
            16 => $this->acceleratorTypes,
            17 => $this->acceleratorCount,
            18 => $this->acceleratorManufacturers,
            19 => $this->acceleratorNames,
            20 => $this->acceleratorTotalMemoryMiB,
            21 => $this->networkBandwidthGbps,
            22 => $this->allowedInstanceTypes,
            23 => $this->maxSpotPriceAsPercentageOfOptimalOnDemandPrice,
            24 => $this->baselinePerformanceFactors,
            25 => $this->requireEncryptionInTransit,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vCpuCount,
            $this->memoryMiB,
            $this->cpuManufacturers,
            $this->memoryGiBPerVCpu,
            $this->excludedInstanceTypes,
            $this->instanceGenerations,
            $this->spotMaxPricePercentageOverLowestPrice,
            $this->onDemandMaxPricePercentageOverLowestPrice,
            $this->bareMetal,
            $this->burstablePerformance,
            $this->requireHibernateSupport,
            $this->networkInterfaceCount,
            $this->localStorage,
            $this->localStorageTypes,
            $this->totalLocalStorageGB,
            $this->baselineEbsBandwidthMbps,
            $this->acceleratorTypes,
            $this->acceleratorCount,
            $this->acceleratorManufacturers,
            $this->acceleratorNames,
            $this->acceleratorTotalMemoryMiB,
            $this->networkBandwidthGbps,
            $this->allowedInstanceTypes,
            $this->maxSpotPriceAsPercentageOfOptimalOnDemandPrice,
            $this->baselinePerformanceFactors,
            $this->requireEncryptionInTransit
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
