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
 * Describes the instance type.
 */
final class InstanceTypeInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceTypeInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_CURRENT_GENERATION;
    private static Schema $SCHEMA_FREE_TIER_ELIGIBLE;
    private static Schema $SCHEMA_SUPPORTED_USAGE_CLASSES;
    private static Schema $SCHEMA_SUPPORTED_ROOT_DEVICE_TYPES;
    private static Schema $SCHEMA_SUPPORTED_VIRTUALIZATION_TYPES;
    private static Schema $SCHEMA_BARE_METAL;
    private static Schema $SCHEMA_HYPERVISOR;
    private static Schema $SCHEMA_PROCESSOR_INFO;
    private static Schema $SCHEMA_V_CPU_INFO;
    private static Schema $SCHEMA_MEMORY_INFO;
    private static Schema $SCHEMA_INSTANCE_STORAGE_SUPPORTED;
    private static Schema $SCHEMA_INSTANCE_STORAGE_INFO;
    private static Schema $SCHEMA_EBS_INFO;
    private static Schema $SCHEMA_NETWORK_INFO;
    private static Schema $SCHEMA_GPU_INFO;
    private static Schema $SCHEMA_FPGA_INFO;
    private static Schema $SCHEMA_PLACEMENT_GROUP_INFO;
    private static Schema $SCHEMA_INFERENCE_ACCELERATOR_INFO;
    private static Schema $SCHEMA_HIBERNATION_SUPPORTED;
    private static Schema $SCHEMA_BURSTABLE_PERFORMANCE_SUPPORTED;
    private static Schema $SCHEMA_DEDICATED_HOSTS_SUPPORTED;
    private static Schema $SCHEMA_AUTO_RECOVERY_SUPPORTED;
    private static Schema $SCHEMA_SUPPORTED_BOOT_MODES;
    private static Schema $SCHEMA_NITRO_ENCLAVES_SUPPORT;
    private static Schema $SCHEMA_NITRO_TPM_SUPPORT;
    private static Schema $SCHEMA_NITRO_TPM_INFO;
    private static Schema $SCHEMA_MEDIA_ACCELERATOR_INFO;
    private static Schema $SCHEMA_NEURON_INFO;
    private static Schema $SCHEMA_PHC_SUPPORT;
    private static Schema $SCHEMA_REBOOT_MIGRATION_SUPPORT;
    private static Schema $SCHEMA_SUPPORTED_IN_REGION;

    public readonly ?InstanceType $instanceType;
    public readonly ?InstanceTypeHypervisor $hypervisor;
    public readonly ?NitroEnclavesSupport $nitroEnclavesSupport;
    public readonly ?NitroTpmSupport $nitroTpmSupport;
    public readonly ?PhcSupport $phcSupport;
    public readonly ?RebootMigrationSupport $rebootMigrationSupport;

    /**
     * @param ?InstanceType $instanceType The instance type. For more information, see Instance types in the Amazon EC2 User
     *        Guide.
     * @param ?bool $currentGeneration Indicates whether the instance type is current generation.
     * @param ?bool $freeTierEligible Indicates whether the instance type is eligible for the free tier.
     * @param list<\Aws\Services\Ec2\Shape\UsageClassType>|null $supportedUsageClasses
     * @param list<\Aws\Services\Ec2\Shape\RootDeviceType>|null $supportedRootDeviceTypes
     * @param list<\Aws\Services\Ec2\Shape\VirtualizationType>|null $supportedVirtualizationTypes
     * @param ?bool $bareMetal Indicates whether the instance is a bare metal instance type.
     * @param ?InstanceTypeHypervisor $hypervisor The hypervisor for the instance type.
     * @param ?ProcessorInfo $processorInfo Describes the processor.
     * @param ?VCpuInfo $vCpuInfo Describes the vCPU configurations for the instance type.
     * @param ?MemoryInfo $memoryInfo Describes the memory for the instance type.
     * @param ?bool $instanceStorageSupported Indicates whether instance storage is supported.
     * @param ?InstanceStorageInfo $instanceStorageInfo Describes the instance storage for the instance type.
     * @param ?EbsInfo $ebsInfo Describes the Amazon EBS settings for the instance type.
     * @param ?NetworkInfo $networkInfo Describes the network settings for the instance type.
     * @param ?GpuInfo $gpuInfo Describes the GPU accelerator settings for the instance type.
     * @param ?FpgaInfo $fpgaInfo Describes the FPGA accelerator settings for the instance type.
     * @param ?PlacementGroupInfo $placementGroupInfo Describes the placement group settings for the instance type.
     * @param ?InferenceAcceleratorInfo $inferenceAcceleratorInfo Describes the Inference accelerator settings for the
     *        instance type.
     * @param ?bool $hibernationSupported Indicates whether On-Demand hibernation is supported.
     * @param ?bool $burstablePerformanceSupported Indicates whether the instance type is a burstable performance T instance
     *        type. For more information, see Burstable performance instances.
     * @param ?bool $dedicatedHostsSupported Indicates whether Dedicated Hosts are supported on the instance type.
     * @param ?bool $autoRecoverySupported Indicates whether Amazon CloudWatch action based recovery is supported.
     * @param list<\Aws\Services\Ec2\Shape\BootModeType>|null $supportedBootModes
     * @param ?NitroEnclavesSupport $nitroEnclavesSupport Indicates whether Nitro Enclaves is supported.
     * @param ?NitroTpmSupport $nitroTpmSupport Indicates whether NitroTPM is supported.
     * @param ?NitroTpmInfo $nitroTpmInfo Describes the supported NitroTPM versions for the instance type.
     * @param ?MediaAcceleratorInfo $mediaAcceleratorInfo Describes the media accelerator settings for the instance type.
     * @param ?NeuronInfo $neuronInfo Describes the Neuron accelerator settings for the instance type.
     * @param ?PhcSupport $phcSupport Indicates whether a local Precision Time Protocol (PTP) hardware clock (PHC) is
     *        supported.
     * @param ?RebootMigrationSupport $rebootMigrationSupport Indicates whether reboot migration during a user-initiated
     *        reboot is supported for instances that have a scheduled system-reboot event. For more information, see Enable
     * or
     *        disable reboot migration in the Amazon EC2 User Guide.
     * @param ?bool $supportedInRegion Indicates whether the instance type is supported in the current Region.
     */
    public function __construct(
        InstanceType|string|null $instanceType = null,
        public readonly ?bool $currentGeneration = null,
        public readonly ?bool $freeTierEligible = null,
        public readonly ?array $supportedUsageClasses = null,
        public readonly ?array $supportedRootDeviceTypes = null,
        public readonly ?array $supportedVirtualizationTypes = null,
        public readonly ?bool $bareMetal = null,
        InstanceTypeHypervisor|string|null $hypervisor = null,
        public readonly ?ProcessorInfo $processorInfo = null,
        public readonly ?VCpuInfo $vCpuInfo = null,
        public readonly ?MemoryInfo $memoryInfo = null,
        public readonly ?bool $instanceStorageSupported = null,
        public readonly ?InstanceStorageInfo $instanceStorageInfo = null,
        public readonly ?EbsInfo $ebsInfo = null,
        public readonly ?NetworkInfo $networkInfo = null,
        public readonly ?GpuInfo $gpuInfo = null,
        public readonly ?FpgaInfo $fpgaInfo = null,
        public readonly ?PlacementGroupInfo $placementGroupInfo = null,
        public readonly ?InferenceAcceleratorInfo $inferenceAcceleratorInfo = null,
        public readonly ?bool $hibernationSupported = null,
        public readonly ?bool $burstablePerformanceSupported = null,
        public readonly ?bool $dedicatedHostsSupported = null,
        public readonly ?bool $autoRecoverySupported = null,
        public readonly ?array $supportedBootModes = null,
        NitroEnclavesSupport|string|null $nitroEnclavesSupport = null,
        NitroTpmSupport|string|null $nitroTpmSupport = null,
        public readonly ?NitroTpmInfo $nitroTpmInfo = null,
        public readonly ?MediaAcceleratorInfo $mediaAcceleratorInfo = null,
        public readonly ?NeuronInfo $neuronInfo = null,
        PhcSupport|string|null $phcSupport = null,
        RebootMigrationSupport|string|null $rebootMigrationSupport = null,
        public readonly ?bool $supportedInRegion = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->hypervisor = $hypervisor === null || $hypervisor instanceof InstanceTypeHypervisor ? $hypervisor : InstanceTypeHypervisor::fromValue($hypervisor);
        $this->nitroEnclavesSupport = $nitroEnclavesSupport === null || $nitroEnclavesSupport instanceof NitroEnclavesSupport ? $nitroEnclavesSupport : NitroEnclavesSupport::fromValue($nitroEnclavesSupport);
        $this->nitroTpmSupport = $nitroTpmSupport === null || $nitroTpmSupport instanceof NitroTpmSupport ? $nitroTpmSupport : NitroTpmSupport::fromValue($nitroTpmSupport);
        $this->phcSupport = $phcSupport === null || $phcSupport instanceof PhcSupport ? $phcSupport : PhcSupport::fromValue($phcSupport);
        $this->rebootMigrationSupport = $rebootMigrationSupport === null || $rebootMigrationSupport instanceof RebootMigrationSupport ? $rebootMigrationSupport : RebootMigrationSupport::fromValue($rebootMigrationSupport);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceTypeInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_TYPE = $m[0];
        self::$SCHEMA_CURRENT_GENERATION = $m[1];
        self::$SCHEMA_FREE_TIER_ELIGIBLE = $m[2];
        self::$SCHEMA_SUPPORTED_USAGE_CLASSES = $m[3];
        self::$SCHEMA_SUPPORTED_ROOT_DEVICE_TYPES = $m[4];
        self::$SCHEMA_SUPPORTED_VIRTUALIZATION_TYPES = $m[5];
        self::$SCHEMA_BARE_METAL = $m[6];
        self::$SCHEMA_HYPERVISOR = $m[7];
        self::$SCHEMA_PROCESSOR_INFO = $m[8];
        self::$SCHEMA_V_CPU_INFO = $m[9];
        self::$SCHEMA_MEMORY_INFO = $m[10];
        self::$SCHEMA_INSTANCE_STORAGE_SUPPORTED = $m[11];
        self::$SCHEMA_INSTANCE_STORAGE_INFO = $m[12];
        self::$SCHEMA_EBS_INFO = $m[13];
        self::$SCHEMA_NETWORK_INFO = $m[14];
        self::$SCHEMA_GPU_INFO = $m[15];
        self::$SCHEMA_FPGA_INFO = $m[16];
        self::$SCHEMA_PLACEMENT_GROUP_INFO = $m[17];
        self::$SCHEMA_INFERENCE_ACCELERATOR_INFO = $m[18];
        self::$SCHEMA_HIBERNATION_SUPPORTED = $m[19];
        self::$SCHEMA_BURSTABLE_PERFORMANCE_SUPPORTED = $m[20];
        self::$SCHEMA_DEDICATED_HOSTS_SUPPORTED = $m[21];
        self::$SCHEMA_AUTO_RECOVERY_SUPPORTED = $m[22];
        self::$SCHEMA_SUPPORTED_BOOT_MODES = $m[23];
        self::$SCHEMA_NITRO_ENCLAVES_SUPPORT = $m[24];
        self::$SCHEMA_NITRO_TPM_SUPPORT = $m[25];
        self::$SCHEMA_NITRO_TPM_INFO = $m[26];
        self::$SCHEMA_MEDIA_ACCELERATOR_INFO = $m[27];
        self::$SCHEMA_NEURON_INFO = $m[28];
        self::$SCHEMA_PHC_SUPPORT = $m[29];
        self::$SCHEMA_REBOOT_MIGRATION_SUPPORT = $m[30];
        self::$SCHEMA_SUPPORTED_IN_REGION = $m[31];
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
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 0);
        }
        if (isset($this->currentGeneration)) {
            $serializer->serializeBoolean(self::$SCHEMA_CURRENT_GENERATION, $this->currentGeneration, 1);
        }
        if (isset($this->freeTierEligible)) {
            $serializer->serializeBoolean(self::$SCHEMA_FREE_TIER_ELIGIBLE, $this->freeTierEligible, 2);
        }
        if (isset($this->supportedUsageClasses)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_USAGE_CLASSES, $this->supportedUsageClasses, 3);
        }
        if (isset($this->supportedRootDeviceTypes)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_ROOT_DEVICE_TYPES, $this->supportedRootDeviceTypes, 4);
        }
        if (isset($this->supportedVirtualizationTypes)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_VIRTUALIZATION_TYPES, $this->supportedVirtualizationTypes, 5);
        }
        if (isset($this->bareMetal)) {
            $serializer->serializeBoolean(self::$SCHEMA_BARE_METAL, $this->bareMetal, 6);
        }
        if (isset($this->hypervisor)) {
            $serializer->serializeString(self::$SCHEMA_HYPERVISOR, $this->hypervisor->value, 7);
        }
        if (isset($this->processorInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_PROCESSOR_INFO, $this->processorInfo, 8);
        }
        if (isset($this->vCpuInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_V_CPU_INFO, $this->vCpuInfo, 9);
        }
        if (isset($this->memoryInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_MEMORY_INFO, $this->memoryInfo, 10);
        }
        if (isset($this->instanceStorageSupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_INSTANCE_STORAGE_SUPPORTED, $this->instanceStorageSupported, 11);
        }
        if (isset($this->instanceStorageInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_STORAGE_INFO, $this->instanceStorageInfo, 12);
        }
        if (isset($this->ebsInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_EBS_INFO, $this->ebsInfo, 13);
        }
        if (isset($this->networkInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_INFO, $this->networkInfo, 14);
        }
        if (isset($this->gpuInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_GPU_INFO, $this->gpuInfo, 15);
        }
        if (isset($this->fpgaInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_FPGA_INFO, $this->fpgaInfo, 16);
        }
        if (isset($this->placementGroupInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_PLACEMENT_GROUP_INFO, $this->placementGroupInfo, 17);
        }
        if (isset($this->inferenceAcceleratorInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_INFERENCE_ACCELERATOR_INFO, $this->inferenceAcceleratorInfo, 18);
        }
        if (isset($this->hibernationSupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_HIBERNATION_SUPPORTED, $this->hibernationSupported, 19);
        }
        if (isset($this->burstablePerformanceSupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_BURSTABLE_PERFORMANCE_SUPPORTED, $this->burstablePerformanceSupported, 20);
        }
        if (isset($this->dedicatedHostsSupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_DEDICATED_HOSTS_SUPPORTED, $this->dedicatedHostsSupported, 21);
        }
        if (isset($this->autoRecoverySupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_AUTO_RECOVERY_SUPPORTED, $this->autoRecoverySupported, 22);
        }
        if (isset($this->supportedBootModes)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_BOOT_MODES, $this->supportedBootModes, 23);
        }
        if (isset($this->nitroEnclavesSupport)) {
            $serializer->serializeString(self::$SCHEMA_NITRO_ENCLAVES_SUPPORT, $this->nitroEnclavesSupport->value, 24);
        }
        if (isset($this->nitroTpmSupport)) {
            $serializer->serializeString(self::$SCHEMA_NITRO_TPM_SUPPORT, $this->nitroTpmSupport->value, 25);
        }
        if (isset($this->nitroTpmInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_NITRO_TPM_INFO, $this->nitroTpmInfo, 26);
        }
        if (isset($this->mediaAcceleratorInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_MEDIA_ACCELERATOR_INFO, $this->mediaAcceleratorInfo, 27);
        }
        if (isset($this->neuronInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_NEURON_INFO, $this->neuronInfo, 28);
        }
        if (isset($this->phcSupport)) {
            $serializer->serializeString(self::$SCHEMA_PHC_SUPPORT, $this->phcSupport->value, 29);
        }
        if (isset($this->rebootMigrationSupport)) {
            $serializer->serializeString(self::$SCHEMA_REBOOT_MIGRATION_SUPPORT, $this->rebootMigrationSupport->value, 30);
        }
        if (isset($this->supportedInRegion)) {
            $serializer->serializeBoolean(self::$SCHEMA_SUPPORTED_IN_REGION, $this->supportedInRegion, 31);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceType,
            1 => $this->currentGeneration,
            2 => $this->freeTierEligible,
            3 => $this->supportedUsageClasses,
            4 => $this->supportedRootDeviceTypes,
            5 => $this->supportedVirtualizationTypes,
            6 => $this->bareMetal,
            7 => $this->hypervisor,
            8 => $this->processorInfo,
            9 => $this->vCpuInfo,
            10 => $this->memoryInfo,
            11 => $this->instanceStorageSupported,
            12 => $this->instanceStorageInfo,
            13 => $this->ebsInfo,
            14 => $this->networkInfo,
            15 => $this->gpuInfo,
            16 => $this->fpgaInfo,
            17 => $this->placementGroupInfo,
            18 => $this->inferenceAcceleratorInfo,
            19 => $this->hibernationSupported,
            20 => $this->burstablePerformanceSupported,
            21 => $this->dedicatedHostsSupported,
            22 => $this->autoRecoverySupported,
            23 => $this->supportedBootModes,
            24 => $this->nitroEnclavesSupport,
            25 => $this->nitroTpmSupport,
            26 => $this->nitroTpmInfo,
            27 => $this->mediaAcceleratorInfo,
            28 => $this->neuronInfo,
            29 => $this->phcSupport,
            30 => $this->rebootMigrationSupport,
            31 => $this->supportedInRegion,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceType,
            $this->currentGeneration,
            $this->freeTierEligible,
            $this->supportedUsageClasses,
            $this->supportedRootDeviceTypes,
            $this->supportedVirtualizationTypes,
            $this->bareMetal,
            $this->hypervisor,
            $this->processorInfo,
            $this->vCpuInfo,
            $this->memoryInfo,
            $this->instanceStorageSupported,
            $this->instanceStorageInfo,
            $this->ebsInfo,
            $this->networkInfo,
            $this->gpuInfo,
            $this->fpgaInfo,
            $this->placementGroupInfo,
            $this->inferenceAcceleratorInfo,
            $this->hibernationSupported,
            $this->burstablePerformanceSupported,
            $this->dedicatedHostsSupported,
            $this->autoRecoverySupported,
            $this->supportedBootModes,
            $this->nitroEnclavesSupport,
            $this->nitroTpmSupport,
            $this->nitroTpmInfo,
            $this->mediaAcceleratorInfo,
            $this->neuronInfo,
            $this->phcSupport,
            $this->rebootMigrationSupport,
            $this->supportedInRegion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
