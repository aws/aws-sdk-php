<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * The information for a launch template.
 */
final class ResponseLaunchTemplateData implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ResponseLaunchTemplateData';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_IAM_INSTANCE_PROFILE;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_NETWORK_INTERFACES;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_MONITORING;
    private static Schema $SCHEMA_PLACEMENT;
    private static Schema $SCHEMA_RAM_DISK_ID;
    private static Schema $SCHEMA_DISABLE_API_TERMINATION;
    private static Schema $SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR;
    private static Schema $SCHEMA_USER_DATA;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_ELASTIC_GPU_SPECIFICATIONS;
    private static Schema $SCHEMA_ELASTIC_INFERENCE_ACCELERATORS;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_SECURITY_GROUPS;
    private static Schema $SCHEMA_INSTANCE_MARKET_OPTIONS;
    private static Schema $SCHEMA_CREDIT_SPECIFICATION;
    private static Schema $SCHEMA_CPU_OPTIONS;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_SPECIFICATION;
    private static Schema $SCHEMA_LICENSE_SPECIFICATIONS;
    private static Schema $SCHEMA_HIBERNATION_OPTIONS;
    private static Schema $SCHEMA_METADATA_OPTIONS;
    private static Schema $SCHEMA_ENCLAVE_OPTIONS;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME_OPTIONS;
    private static Schema $SCHEMA_MAINTENANCE_OPTIONS;
    private static Schema $SCHEMA_DISABLE_API_STOP;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_NETWORK_PERFORMANCE_OPTIONS;
    private static Schema $SCHEMA_SECONDARY_INTERFACES;

    public readonly ?InstanceType $instanceType;
    public readonly ?ShutdownBehavior $instanceInitiatedShutdownBehavior;

    /**
     * @param ?string $kernelId The ID of the kernel, if applicable.
     * @param ?bool $ebsOptimized Indicates whether the instance is optimized for Amazon EBS I/O.
     * @param ?LaunchTemplateIamInstanceProfileSpecification $iamInstanceProfile The IAM instance profile.
     * @param list<\Aws\Services\Ec2\Shape\LaunchTemplateBlockDeviceMapping>|null $blockDeviceMappings
     * @param list<\Aws\Services\Ec2\Shape\LaunchTemplateInstanceNetworkInterfaceSpecification>|null $networkInterfaces
     * @param ?string $imageId The ID of the AMI or a Systems Manager parameter. The Systems Manager parameter will resolve
     *        to the ID of the AMI at instance launch. The value depends on what you specified in the request. The possible
     * values
     *        are: If an AMI ID was specified in the request, then this is the AMI ID. If a Systems Manager parameter was
     * specified
     *        in the request, and ResolveAlias was configured as true, then this is the AMI ID that the parameter is mapped
     * to in
     *        the Parameter Store. If a Systems Manager parameter was specified in the request, and ResolveAlias was
     * configured as
     *        false, then this is the parameter value. For more information, see Use a Systems Manager parameter instead of
     * an AMI
     *        ID in the Amazon EC2 User Guide.
     * @param ?InstanceType $instanceType The instance type.
     * @param ?string $keyName The name of the key pair.
     * @param ?LaunchTemplatesMonitoring $monitoring The monitoring for the instance.
     * @param ?LaunchTemplatePlacement $placement The placement of the instance.
     * @param ?string $ramDiskId The ID of the RAM disk, if applicable.
     * @param ?bool $disableApiTermination If set to true, indicates that the instance cannot be terminated using the Amazon
     *        EC2 console, command line tool, or API.
     * @param ?ShutdownBehavior $instanceInitiatedShutdownBehavior Indicates whether an instance stops or terminates when
     *        you initiate shutdown from the instance (using the operating system command for system shutdown).
     * @param ?string $userData The user data for the instance.
     * @param list<\Aws\Services\Ec2\Shape\LaunchTemplateTagSpecification>|null $tagSpecifications
     * @param list<\Aws\Services\Ec2\Shape\ElasticGpuSpecificationResponse>|null $elasticGpuSpecifications
     * @param list<\Aws\Services\Ec2\Shape\LaunchTemplateElasticInferenceAcceleratorResponse>|null $elasticInferenceAccelerators
     * @param list<string>|null $securityGroupIds
     * @param list<string>|null $securityGroups
     * @param ?LaunchTemplateInstanceMarketOptions $instanceMarketOptions The market (purchasing) option for the instances.
     * @param ?CreditSpecification $creditSpecification The credit option for CPU usage of the instance.
     * @param ?LaunchTemplateCpuOptions $cpuOptions The CPU options for the instance. For more information, see CPU options
     *        for Amazon EC2 instances in the Amazon EC2 User Guide.
     * @param ?LaunchTemplateCapacityReservationSpecificationResponse $capacityReservationSpecification Information about
     *        the Capacity Reservation targeting option.
     * @param list<\Aws\Services\Ec2\Shape\LaunchTemplateLicenseConfiguration>|null $licenseSpecifications
     * @param ?LaunchTemplateHibernationOptions $hibernationOptions Indicates whether an instance is configured for
     *        hibernation. For more information, see Hibernate your Amazon EC2 instance in the Amazon EC2 User Guide.
     * @param ?LaunchTemplateInstanceMetadataOptions $metadataOptions The metadata options for the instance. For more
     *        information, see Configure the Instance Metadata Service options in the Amazon EC2 User Guide.
     * @param ?LaunchTemplateEnclaveOptions $enclaveOptions Indicates whether the instance is enabled for Amazon Web
     *        Services Nitro Enclaves.
     * @param ?InstanceRequirements $instanceRequirements The attributes for the instance types. When you specify instance
     *        attributes, Amazon EC2 will identify instance types with these attributes. If you specify
     * InstanceRequirements, you
     *        can't specify InstanceTypes.
     * @param ?LaunchTemplatePrivateDnsNameOptions $privateDnsNameOptions The options for the instance hostname.
     * @param ?LaunchTemplateInstanceMaintenanceOptions $maintenanceOptions The maintenance options for your instance.
     * @param ?bool $disableApiStop Indicates whether the instance is enabled for stop protection. For more information, see
     *        Enable stop protection for your EC2 instances in the Amazon EC2 User Guide.
     * @param ?OperatorResponse $operator The entity that manages the launch template.
     * @param ?LaunchTemplateNetworkPerformanceOptions $networkPerformanceOptions Contains the launch template settings for
     *        network performance options for your instance.
     * @param list<\Aws\Services\Ec2\Shape\LaunchTemplateInstanceSecondaryInterfaceSpecification>|null $secondaryInterfaces
     */
    public function __construct(
        public readonly ?string $kernelId = null,
        public readonly ?bool $ebsOptimized = null,
        public readonly ?LaunchTemplateIamInstanceProfileSpecification $iamInstanceProfile = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?array $networkInterfaces = null,
        public readonly ?string $imageId = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?string $keyName = null,
        public readonly ?LaunchTemplatesMonitoring $monitoring = null,
        public readonly ?LaunchTemplatePlacement $placement = null,
        public readonly ?string $ramDiskId = null,
        public readonly ?bool $disableApiTermination = null,
        ShutdownBehavior|string|null $instanceInitiatedShutdownBehavior = null,
        /** @sensitive */
        public readonly ?string $userData = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?array $elasticGpuSpecifications = null,
        public readonly ?array $elasticInferenceAccelerators = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?array $securityGroups = null,
        public readonly ?LaunchTemplateInstanceMarketOptions $instanceMarketOptions = null,
        public readonly ?CreditSpecification $creditSpecification = null,
        public readonly ?LaunchTemplateCpuOptions $cpuOptions = null,
        public readonly ?LaunchTemplateCapacityReservationSpecificationResponse $capacityReservationSpecification = null,
        public readonly ?array $licenseSpecifications = null,
        public readonly ?LaunchTemplateHibernationOptions $hibernationOptions = null,
        public readonly ?LaunchTemplateInstanceMetadataOptions $metadataOptions = null,
        public readonly ?LaunchTemplateEnclaveOptions $enclaveOptions = null,
        public readonly ?InstanceRequirements $instanceRequirements = null,
        public readonly ?LaunchTemplatePrivateDnsNameOptions $privateDnsNameOptions = null,
        public readonly ?LaunchTemplateInstanceMaintenanceOptions $maintenanceOptions = null,
        public readonly ?bool $disableApiStop = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?LaunchTemplateNetworkPerformanceOptions $networkPerformanceOptions = null,
        public readonly ?array $secondaryInterfaces = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->instanceInitiatedShutdownBehavior = $instanceInitiatedShutdownBehavior === null || $instanceInitiatedShutdownBehavior instanceof ShutdownBehavior ? $instanceInitiatedShutdownBehavior : ShutdownBehavior::fromValue($instanceInitiatedShutdownBehavior);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::responseLaunchTemplateData();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KERNEL_ID = $m[0];
        self::$SCHEMA_EBS_OPTIMIZED = $m[1];
        self::$SCHEMA_IAM_INSTANCE_PROFILE = $m[2];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[3];
        self::$SCHEMA_NETWORK_INTERFACES = $m[4];
        self::$SCHEMA_IMAGE_ID = $m[5];
        self::$SCHEMA_INSTANCE_TYPE = $m[6];
        self::$SCHEMA_KEY_NAME = $m[7];
        self::$SCHEMA_MONITORING = $m[8];
        self::$SCHEMA_PLACEMENT = $m[9];
        self::$SCHEMA_RAM_DISK_ID = $m[10];
        self::$SCHEMA_DISABLE_API_TERMINATION = $m[11];
        self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR = $m[12];
        self::$SCHEMA_USER_DATA = $m[13];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[14];
        self::$SCHEMA_ELASTIC_GPU_SPECIFICATIONS = $m[15];
        self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATORS = $m[16];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[17];
        self::$SCHEMA_SECURITY_GROUPS = $m[18];
        self::$SCHEMA_INSTANCE_MARKET_OPTIONS = $m[19];
        self::$SCHEMA_CREDIT_SPECIFICATION = $m[20];
        self::$SCHEMA_CPU_OPTIONS = $m[21];
        self::$SCHEMA_CAPACITY_RESERVATION_SPECIFICATION = $m[22];
        self::$SCHEMA_LICENSE_SPECIFICATIONS = $m[23];
        self::$SCHEMA_HIBERNATION_OPTIONS = $m[24];
        self::$SCHEMA_METADATA_OPTIONS = $m[25];
        self::$SCHEMA_ENCLAVE_OPTIONS = $m[26];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[27];
        self::$SCHEMA_PRIVATE_DNS_NAME_OPTIONS = $m[28];
        self::$SCHEMA_MAINTENANCE_OPTIONS = $m[29];
        self::$SCHEMA_DISABLE_API_STOP = $m[30];
        self::$SCHEMA_OPERATOR = $m[31];
        self::$SCHEMA_NETWORK_PERFORMANCE_OPTIONS = $m[32];
        self::$SCHEMA_SECONDARY_INTERFACES = $m[33];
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
        if (isset($this->kernelId)) {
            $serializer->serializeString(self::$SCHEMA_KERNEL_ID, $this->kernelId, 0);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 1);
        }
        if (isset($this->iamInstanceProfile)) {
            $serializer->serializeStruct(self::$SCHEMA_IAM_INSTANCE_PROFILE, $this->iamInstanceProfile, 2);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 3);
        }
        if (isset($this->networkInterfaces)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_INTERFACES, $this->networkInterfaces, 4);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 5);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 6);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 7);
        }
        if (isset($this->monitoring)) {
            $serializer->serializeStruct(self::$SCHEMA_MONITORING, $this->monitoring, 8);
        }
        if (isset($this->placement)) {
            $serializer->serializeStruct(self::$SCHEMA_PLACEMENT, $this->placement, 9);
        }
        if (isset($this->ramDiskId)) {
            $serializer->serializeString(self::$SCHEMA_RAM_DISK_ID, $this->ramDiskId, 10);
        }
        if (isset($this->disableApiTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DISABLE_API_TERMINATION, $this->disableApiTermination, 11);
        }
        if (isset($this->instanceInitiatedShutdownBehavior)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR, $this->instanceInitiatedShutdownBehavior->value, 12);
        }
        if (isset($this->userData)) {
            $serializer->serializeString(self::$SCHEMA_USER_DATA, $this->userData, 13);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 14);
        }
        if (isset($this->elasticGpuSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_ELASTIC_GPU_SPECIFICATIONS, $this->elasticGpuSpecifications, 15);
        }
        if (isset($this->elasticInferenceAccelerators)) {
            $serializer->serializeList(self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATORS, $this->elasticInferenceAccelerators, 16);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 17);
        }
        if (isset($this->securityGroups)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUPS, $this->securityGroups, 18);
        }
        if (isset($this->instanceMarketOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_MARKET_OPTIONS, $this->instanceMarketOptions, 19);
        }
        if (isset($this->creditSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_CREDIT_SPECIFICATION, $this->creditSpecification, 20);
        }
        if (isset($this->cpuOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CPU_OPTIONS, $this->cpuOptions, 21);
        }
        if (isset($this->capacityReservationSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_RESERVATION_SPECIFICATION, $this->capacityReservationSpecification, 22);
        }
        if (isset($this->licenseSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_LICENSE_SPECIFICATIONS, $this->licenseSpecifications, 23);
        }
        if (isset($this->hibernationOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_HIBERNATION_OPTIONS, $this->hibernationOptions, 24);
        }
        if (isset($this->metadataOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_METADATA_OPTIONS, $this->metadataOptions, 25);
        }
        if (isset($this->enclaveOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ENCLAVE_OPTIONS, $this->enclaveOptions, 26);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 27);
        }
        if (isset($this->privateDnsNameOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_PRIVATE_DNS_NAME_OPTIONS, $this->privateDnsNameOptions, 28);
        }
        if (isset($this->maintenanceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_MAINTENANCE_OPTIONS, $this->maintenanceOptions, 29);
        }
        if (isset($this->disableApiStop)) {
            $serializer->serializeBoolean(self::$SCHEMA_DISABLE_API_STOP, $this->disableApiStop, 30);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 31);
        }
        if (isset($this->networkPerformanceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_PERFORMANCE_OPTIONS, $this->networkPerformanceOptions, 32);
        }
        if (isset($this->secondaryInterfaces)) {
            $serializer->serializeList(self::$SCHEMA_SECONDARY_INTERFACES, $this->secondaryInterfaces, 33);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->kernelId,
            1 => $this->ebsOptimized,
            2 => $this->iamInstanceProfile,
            3 => $this->blockDeviceMappings,
            4 => $this->networkInterfaces,
            5 => $this->imageId,
            6 => $this->instanceType,
            7 => $this->keyName,
            8 => $this->monitoring,
            9 => $this->placement,
            10 => $this->ramDiskId,
            11 => $this->disableApiTermination,
            12 => $this->instanceInitiatedShutdownBehavior,
            13 => $this->userData,
            14 => $this->tagSpecifications,
            15 => $this->elasticGpuSpecifications,
            16 => $this->elasticInferenceAccelerators,
            17 => $this->securityGroupIds,
            18 => $this->securityGroups,
            19 => $this->instanceMarketOptions,
            20 => $this->creditSpecification,
            21 => $this->cpuOptions,
            22 => $this->capacityReservationSpecification,
            23 => $this->licenseSpecifications,
            24 => $this->hibernationOptions,
            25 => $this->metadataOptions,
            26 => $this->enclaveOptions,
            27 => $this->instanceRequirements,
            28 => $this->privateDnsNameOptions,
            29 => $this->maintenanceOptions,
            30 => $this->disableApiStop,
            31 => $this->operator,
            32 => $this->networkPerformanceOptions,
            33 => $this->secondaryInterfaces,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->kernelId,
            $this->ebsOptimized,
            $this->iamInstanceProfile,
            $this->blockDeviceMappings,
            $this->networkInterfaces,
            $this->imageId,
            $this->instanceType,
            $this->keyName,
            $this->monitoring,
            $this->placement,
            $this->ramDiskId,
            $this->disableApiTermination,
            $this->instanceInitiatedShutdownBehavior,
            $this->userData,
            $this->tagSpecifications,
            $this->elasticGpuSpecifications,
            $this->elasticInferenceAccelerators,
            $this->securityGroupIds,
            $this->securityGroups,
            $this->instanceMarketOptions,
            $this->creditSpecification,
            $this->cpuOptions,
            $this->capacityReservationSpecification,
            $this->licenseSpecifications,
            $this->hibernationOptions,
            $this->metadataOptions,
            $this->enclaveOptions,
            $this->instanceRequirements,
            $this->privateDnsNameOptions,
            $this->maintenanceOptions,
            $this->disableApiStop,
            $this->operator,
            $this->networkPerformanceOptions,
            $this->secondaryInterfaces
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
