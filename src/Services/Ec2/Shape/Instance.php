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
 * Describes an instance.
 */
final class Instance implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Instance';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARCHITECTURE;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_ENA_SUPPORT;
    private static Schema $SCHEMA_HYPERVISOR;
    private static Schema $SCHEMA_IAM_INSTANCE_PROFILE;
    private static Schema $SCHEMA_INSTANCE_LIFECYCLE;
    private static Schema $SCHEMA_ELASTIC_GPU_ASSOCIATIONS;
    private static Schema $SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATIONS;
    private static Schema $SCHEMA_NETWORK_INTERFACES;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_ROOT_DEVICE_NAME;
    private static Schema $SCHEMA_ROOT_DEVICE_TYPE;
    private static Schema $SCHEMA_SECURITY_GROUPS;
    private static Schema $SCHEMA_SOURCE_DEST_CHECK;
    private static Schema $SCHEMA_SPOT_INSTANCE_REQUEST_ID;
    private static Schema $SCHEMA_SRIOV_NET_SUPPORT;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VIRTUALIZATION_TYPE;
    private static Schema $SCHEMA_CPU_OPTIONS;
    private static Schema $SCHEMA_CAPACITY_BLOCK_ID;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_SPECIFICATION;
    private static Schema $SCHEMA_HIBERNATION_OPTIONS;
    private static Schema $SCHEMA_LICENSES;
    private static Schema $SCHEMA_METADATA_OPTIONS;
    private static Schema $SCHEMA_ENCLAVE_OPTIONS;
    private static Schema $SCHEMA_BOOT_MODE;
    private static Schema $SCHEMA_PLATFORM_DETAILS;
    private static Schema $SCHEMA_USAGE_OPERATION;
    private static Schema $SCHEMA_USAGE_OPERATION_UPDATE_TIME;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME_OPTIONS;
    private static Schema $SCHEMA_IPV6_ADDRESS;
    private static Schema $SCHEMA_TPM_SUPPORT;
    private static Schema $SCHEMA_MAINTENANCE_OPTIONS;
    private static Schema $SCHEMA_CURRENT_INSTANCE_BOOT_MODE;
    private static Schema $SCHEMA_NETWORK_PERFORMANCE_OPTIONS;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_SECONDARY_INTERFACES;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME;
    private static Schema $SCHEMA_PUBLIC_DNS_NAME;
    private static Schema $SCHEMA_STATE_TRANSITION_REASON;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_AMI_LAUNCH_INDEX;
    private static Schema $SCHEMA_PRODUCT_CODES;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_LAUNCH_TIME;
    private static Schema $SCHEMA_PLACEMENT;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_RAMDISK_ID;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_MONITORING;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_PUBLIC_IP_ADDRESS;

    public readonly ?ArchitectureValues $architecture;
    public readonly ?HypervisorType $hypervisor;
    public readonly ?InstanceLifecycleType $instanceLifecycle;
    public readonly ?DeviceType $rootDeviceType;
    public readonly ?VirtualizationType $virtualizationType;
    public readonly ?BootModeValues $bootMode;
    public readonly ?InstanceBootModeValues $currentInstanceBootMode;
    public readonly ?InstanceType $instanceType;
    public readonly ?PlatformValues $platform;

    /**
     * @param ?ArchitectureValues $architecture The architecture of the image.
     * @param list<\Aws\Services\Ec2\Shape\InstanceBlockDeviceMapping>|null $blockDeviceMappings
     * @param ?string $clientToken The idempotency token you provided when you launched the instance, if applicable.
     * @param ?bool $ebsOptimized Indicates whether the instance is optimized for Amazon EBS I/O. This optimization provides
     *        dedicated throughput to Amazon EBS and an optimized configuration stack to provide optimal I/O performance.
     * This
     *        optimization isn't available with all instance types. Additional usage charges apply when using an EBS
     * Optimized
     *        instance.
     * @param ?bool $enaSupport Specifies whether enhanced networking with ENA is enabled.
     * @param ?HypervisorType $hypervisor The hypervisor type of the instance. The value xen is used for both Xen and Nitro
     *        hypervisors.
     * @param ?IamInstanceProfile $iamInstanceProfile The IAM instance profile associated with the instance, if applicable.
     * @param ?InstanceLifecycleType $instanceLifecycle Indicates whether this is a Spot Instance or a Scheduled Instance.
     * @param list<\Aws\Services\Ec2\Shape\ElasticGpuAssociation>|null $elasticGpuAssociations
     * @param list<\Aws\Services\Ec2\Shape\ElasticInferenceAcceleratorAssociation>|null $elasticInferenceAcceleratorAssociations
     * @param list<\Aws\Services\Ec2\Shape\InstanceNetworkInterface>|null $networkInterfaces
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost.
     * @param ?string $rootDeviceName The device name of the root device volume (for example, /dev/sda1).
     * @param ?DeviceType $rootDeviceType The root device type used by the AMI. The AMI can use an EBS volume or an instance
     *        store volume.
     * @param list<\Aws\Services\Ec2\Shape\GroupIdentifier>|null $securityGroups
     * @param ?bool $sourceDestCheck Indicates whether source/destination checking is enabled.
     * @param ?string $spotInstanceRequestId If the request is a Spot Instance request, the ID of the request.
     * @param ?string $sriovNetSupport Specifies whether enhanced networking with the Intel 82599 Virtual Function interface
     *        is enabled.
     * @param ?StateReason $stateReason The reason for the most recent state transition.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?VirtualizationType $virtualizationType The virtualization type of the instance.
     * @param ?CpuOptions $cpuOptions The CPU options for the instance.
     * @param ?string $capacityBlockId The ID of the Capacity Block. For P5 instances, a Capacity Block ID refers to a group
     *        of instances. For Trn2u instances, a capacity block ID refers to an EC2 UltraServer.
     * @param ?string $capacityReservationId The ID of the Capacity Reservation.
     * @param ?CapacityReservationSpecificationResponse $capacityReservationSpecification Information about the Capacity
     *        Reservation targeting option.
     * @param ?HibernationOptions $hibernationOptions Indicates whether the instance is enabled for hibernation.
     * @param list<\Aws\Services\Ec2\Shape\LicenseConfiguration>|null $licenses
     * @param ?InstanceMetadataOptionsResponse $metadataOptions The metadata options for the instance.
     * @param ?EnclaveOptions $enclaveOptions Indicates whether the instance is enabled for Amazon Web Services Nitro
     *        Enclaves.
     * @param ?BootModeValues $bootMode The boot mode that was specified by the AMI. If the value is uefi-preferred, the AMI
     *        supports both UEFI and Legacy BIOS. The currentInstanceBootMode parameter is the boot mode that is used to
     * boot the
     *        instance at launch or start. The operating system contained in the AMI must be configured to support the
     * specified
     *        boot mode. For more information, see Boot modes in the Amazon EC2 User Guide.
     * @param ?string $platformDetails The platform details value for the instance. For more information, see AMI billing
     *        information fields in the Amazon EC2 User Guide.
     * @param ?string $usageOperation The usage operation value for the instance. For more information, see AMI billing
     *        information fields in the Amazon EC2 User Guide.
     * @param ?float $usageOperationUpdateTime The time that the usage operation was last updated.
     * @param ?PrivateDnsNameOptionsResponse $privateDnsNameOptions The options for the instance hostname.
     * @param ?string $ipv6Address The IPv6 address assigned to the instance.
     * @param ?string $tpmSupport If the instance is configured for NitroTPM support, the value is v2.0. For more
     *        information, see NitroTPM in the Amazon EC2 User Guide.
     * @param ?InstanceMaintenanceOptions $maintenanceOptions Provides information on the recovery and maintenance options
     *        of your instance.
     * @param ?InstanceBootModeValues $currentInstanceBootMode The boot mode that is used to boot the instance at launch or
     *        start. For more information, see Boot modes in the Amazon EC2 User Guide.
     * @param ?InstanceNetworkPerformanceOptions $networkPerformanceOptions Contains settings for the network performance
     *        options for your instance.
     * @param ?OperatorResponse $operator The service provider that manages the instance.
     * @param list<\Aws\Services\Ec2\Shape\InstanceSecondaryInterface>|null $secondaryInterfaces
     * @param ?string $instanceId The ID of the instance.
     * @param ?string $imageId The ID of the AMI used to launch the instance.
     * @param ?InstanceState $state The current state of the instance.
     * @param ?string $privateDnsName [IPv4 only] The private DNS hostname name assigned to the instance. This DNS hostname
     *        can only be used inside the Amazon EC2 network. This name is not available until the instance enters the
     * running
     *        state. The Amazon-provided DNS server resolves Amazon-provided private DNS hostnames if you've enabled DNS
     * resolution
     *        and DNS hostnames in your VPC. If you are not using the Amazon-provided DNS server in your VPC, your custom
     * domain
     *        name servers must resolve the hostname as appropriate.
     * @param ?string $publicDnsName The public DNS name assigned to the instance. This name is not available until the
     *        instance enters the running state. This name is only available if you've enabled DNS hostnames for your VPC.
     * The
     *        format of this name depends on the public hostname type.
     * @param ?string $stateTransitionReason The reason for the most recent state transition. This might be an empty string.
     * @param ?string $keyName The name of the key pair, if this instance was launched with an associated key pair.
     * @param ?int $amiLaunchIndex The AMI launch index, which can be used to find this instance in the launch group.
     * @param list<\Aws\Services\Ec2\Shape\ProductCode>|null $productCodes
     * @param ?InstanceType $instanceType The instance type.
     * @param ?float $launchTime The time that the instance was last launched. To determine the time that instance was first
     *        launched, see the attachment time for the primary network interface.
     * @param ?Placement $placement The location where the instance launched, if applicable.
     * @param ?string $kernelId The kernel associated with this instance, if applicable.
     * @param ?string $ramdiskId The RAM disk associated with this instance, if applicable.
     * @param ?PlatformValues $platform The platform. This value is windows for Windows instances; otherwise, it is empty.
     * @param ?Monitoring $monitoring The monitoring for the instance.
     * @param ?string $subnetId The ID of the subnet in which the instance is running.
     * @param ?string $vpcId The ID of the VPC in which the instance is running.
     * @param ?string $privateIpAddress The private IPv4 address assigned to the instance.
     * @param ?string $publicIpAddress The public IPv4 address, or the Carrier IP address assigned to the instance, if
     *        applicable. A Carrier IP address only applies to an instance launched in a subnet associated with a Wavelength
     * Zone.
     */
    public function __construct(
        ArchitectureValues|string|null $architecture = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $ebsOptimized = null,
        public readonly ?bool $enaSupport = null,
        HypervisorType|string|null $hypervisor = null,
        public readonly ?IamInstanceProfile $iamInstanceProfile = null,
        InstanceLifecycleType|string|null $instanceLifecycle = null,
        public readonly ?array $elasticGpuAssociations = null,
        public readonly ?array $elasticInferenceAcceleratorAssociations = null,
        public readonly ?array $networkInterfaces = null,
        public readonly ?string $outpostArn = null,
        public readonly ?string $rootDeviceName = null,
        DeviceType|string|null $rootDeviceType = null,
        public readonly ?array $securityGroups = null,
        public readonly ?bool $sourceDestCheck = null,
        public readonly ?string $spotInstanceRequestId = null,
        public readonly ?string $sriovNetSupport = null,
        public readonly ?StateReason $stateReason = null,
        public readonly ?array $tags = null,
        VirtualizationType|string|null $virtualizationType = null,
        public readonly ?CpuOptions $cpuOptions = null,
        public readonly ?string $capacityBlockId = null,
        public readonly ?string $capacityReservationId = null,
        public readonly ?CapacityReservationSpecificationResponse $capacityReservationSpecification = null,
        public readonly ?HibernationOptions $hibernationOptions = null,
        public readonly ?array $licenses = null,
        public readonly ?InstanceMetadataOptionsResponse $metadataOptions = null,
        public readonly ?EnclaveOptions $enclaveOptions = null,
        BootModeValues|string|null $bootMode = null,
        public readonly ?string $platformDetails = null,
        public readonly ?string $usageOperation = null,
        public readonly ?float $usageOperationUpdateTime = null,
        public readonly ?PrivateDnsNameOptionsResponse $privateDnsNameOptions = null,
        public readonly ?string $ipv6Address = null,
        public readonly ?string $tpmSupport = null,
        public readonly ?InstanceMaintenanceOptions $maintenanceOptions = null,
        InstanceBootModeValues|string|null $currentInstanceBootMode = null,
        public readonly ?InstanceNetworkPerformanceOptions $networkPerformanceOptions = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?array $secondaryInterfaces = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $imageId = null,
        public readonly ?InstanceState $state = null,
        public readonly ?string $privateDnsName = null,
        public readonly ?string $publicDnsName = null,
        public readonly ?string $stateTransitionReason = null,
        public readonly ?string $keyName = null,
        public readonly ?int $amiLaunchIndex = null,
        public readonly ?array $productCodes = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?float $launchTime = null,
        public readonly ?Placement $placement = null,
        public readonly ?string $kernelId = null,
        public readonly ?string $ramdiskId = null,
        PlatformValues|string|null $platform = null,
        public readonly ?Monitoring $monitoring = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?string $publicIpAddress = null
    ) {
        $this->architecture = $architecture === null || $architecture instanceof ArchitectureValues ? $architecture : ArchitectureValues::fromValue($architecture);
        $this->hypervisor = $hypervisor === null || $hypervisor instanceof HypervisorType ? $hypervisor : HypervisorType::fromValue($hypervisor);
        $this->instanceLifecycle = $instanceLifecycle === null || $instanceLifecycle instanceof InstanceLifecycleType ? $instanceLifecycle : InstanceLifecycleType::fromValue($instanceLifecycle);
        $this->rootDeviceType = $rootDeviceType === null || $rootDeviceType instanceof DeviceType ? $rootDeviceType : DeviceType::fromValue($rootDeviceType);
        $this->virtualizationType = $virtualizationType === null || $virtualizationType instanceof VirtualizationType ? $virtualizationType : VirtualizationType::fromValue($virtualizationType);
        $this->bootMode = $bootMode === null || $bootMode instanceof BootModeValues ? $bootMode : BootModeValues::fromValue($bootMode);
        $this->currentInstanceBootMode = $currentInstanceBootMode === null || $currentInstanceBootMode instanceof InstanceBootModeValues ? $currentInstanceBootMode : InstanceBootModeValues::fromValue($currentInstanceBootMode);
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->platform = $platform === null || $platform instanceof PlatformValues ? $platform : PlatformValues::fromValue($platform);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instance();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARCHITECTURE = $m[0];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_EBS_OPTIMIZED = $m[3];
        self::$SCHEMA_ENA_SUPPORT = $m[4];
        self::$SCHEMA_HYPERVISOR = $m[5];
        self::$SCHEMA_IAM_INSTANCE_PROFILE = $m[6];
        self::$SCHEMA_INSTANCE_LIFECYCLE = $m[7];
        self::$SCHEMA_ELASTIC_GPU_ASSOCIATIONS = $m[8];
        self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATIONS = $m[9];
        self::$SCHEMA_NETWORK_INTERFACES = $m[10];
        self::$SCHEMA_OUTPOST_ARN = $m[11];
        self::$SCHEMA_ROOT_DEVICE_NAME = $m[12];
        self::$SCHEMA_ROOT_DEVICE_TYPE = $m[13];
        self::$SCHEMA_SECURITY_GROUPS = $m[14];
        self::$SCHEMA_SOURCE_DEST_CHECK = $m[15];
        self::$SCHEMA_SPOT_INSTANCE_REQUEST_ID = $m[16];
        self::$SCHEMA_SRIOV_NET_SUPPORT = $m[17];
        self::$SCHEMA_STATE_REASON = $m[18];
        self::$SCHEMA_TAGS = $m[19];
        self::$SCHEMA_VIRTUALIZATION_TYPE = $m[20];
        self::$SCHEMA_CPU_OPTIONS = $m[21];
        self::$SCHEMA_CAPACITY_BLOCK_ID = $m[22];
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[23];
        self::$SCHEMA_CAPACITY_RESERVATION_SPECIFICATION = $m[24];
        self::$SCHEMA_HIBERNATION_OPTIONS = $m[25];
        self::$SCHEMA_LICENSES = $m[26];
        self::$SCHEMA_METADATA_OPTIONS = $m[27];
        self::$SCHEMA_ENCLAVE_OPTIONS = $m[28];
        self::$SCHEMA_BOOT_MODE = $m[29];
        self::$SCHEMA_PLATFORM_DETAILS = $m[30];
        self::$SCHEMA_USAGE_OPERATION = $m[31];
        self::$SCHEMA_USAGE_OPERATION_UPDATE_TIME = $m[32];
        self::$SCHEMA_PRIVATE_DNS_NAME_OPTIONS = $m[33];
        self::$SCHEMA_IPV6_ADDRESS = $m[34];
        self::$SCHEMA_TPM_SUPPORT = $m[35];
        self::$SCHEMA_MAINTENANCE_OPTIONS = $m[36];
        self::$SCHEMA_CURRENT_INSTANCE_BOOT_MODE = $m[37];
        self::$SCHEMA_NETWORK_PERFORMANCE_OPTIONS = $m[38];
        self::$SCHEMA_OPERATOR = $m[39];
        self::$SCHEMA_SECONDARY_INTERFACES = $m[40];
        self::$SCHEMA_INSTANCE_ID = $m[41];
        self::$SCHEMA_IMAGE_ID = $m[42];
        self::$SCHEMA_STATE = $m[43];
        self::$SCHEMA_PRIVATE_DNS_NAME = $m[44];
        self::$SCHEMA_PUBLIC_DNS_NAME = $m[45];
        self::$SCHEMA_STATE_TRANSITION_REASON = $m[46];
        self::$SCHEMA_KEY_NAME = $m[47];
        self::$SCHEMA_AMI_LAUNCH_INDEX = $m[48];
        self::$SCHEMA_PRODUCT_CODES = $m[49];
        self::$SCHEMA_INSTANCE_TYPE = $m[50];
        self::$SCHEMA_LAUNCH_TIME = $m[51];
        self::$SCHEMA_PLACEMENT = $m[52];
        self::$SCHEMA_KERNEL_ID = $m[53];
        self::$SCHEMA_RAMDISK_ID = $m[54];
        self::$SCHEMA_PLATFORM = $m[55];
        self::$SCHEMA_MONITORING = $m[56];
        self::$SCHEMA_SUBNET_ID = $m[57];
        self::$SCHEMA_VPC_ID = $m[58];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[59];
        self::$SCHEMA_PUBLIC_IP_ADDRESS = $m[60];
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
        if (isset($this->architecture)) {
            $serializer->serializeString(self::$SCHEMA_ARCHITECTURE, $this->architecture->value, 0);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 3);
        }
        if (isset($this->enaSupport)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENA_SUPPORT, $this->enaSupport, 4);
        }
        if (isset($this->hypervisor)) {
            $serializer->serializeString(self::$SCHEMA_HYPERVISOR, $this->hypervisor->value, 5);
        }
        if (isset($this->iamInstanceProfile)) {
            $serializer->serializeStruct(self::$SCHEMA_IAM_INSTANCE_PROFILE, $this->iamInstanceProfile, 6);
        }
        if (isset($this->instanceLifecycle)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_LIFECYCLE, $this->instanceLifecycle->value, 7);
        }
        if (isset($this->elasticGpuAssociations)) {
            $serializer->serializeList(self::$SCHEMA_ELASTIC_GPU_ASSOCIATIONS, $this->elasticGpuAssociations, 8);
        }
        if (isset($this->elasticInferenceAcceleratorAssociations)) {
            $serializer->serializeList(self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATOR_ASSOCIATIONS, $this->elasticInferenceAcceleratorAssociations, 9);
        }
        if (isset($this->networkInterfaces)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_INTERFACES, $this->networkInterfaces, 10);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 11);
        }
        if (isset($this->rootDeviceName)) {
            $serializer->serializeString(self::$SCHEMA_ROOT_DEVICE_NAME, $this->rootDeviceName, 12);
        }
        if (isset($this->rootDeviceType)) {
            $serializer->serializeString(self::$SCHEMA_ROOT_DEVICE_TYPE, $this->rootDeviceType->value, 13);
        }
        if (isset($this->securityGroups)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUPS, $this->securityGroups, 14);
        }
        if (isset($this->sourceDestCheck)) {
            $serializer->serializeBoolean(self::$SCHEMA_SOURCE_DEST_CHECK, $this->sourceDestCheck, 15);
        }
        if (isset($this->spotInstanceRequestId)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_INSTANCE_REQUEST_ID, $this->spotInstanceRequestId, 16);
        }
        if (isset($this->sriovNetSupport)) {
            $serializer->serializeString(self::$SCHEMA_SRIOV_NET_SUPPORT, $this->sriovNetSupport, 17);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeStruct(self::$SCHEMA_STATE_REASON, $this->stateReason, 18);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 19);
        }
        if (isset($this->virtualizationType)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUALIZATION_TYPE, $this->virtualizationType->value, 20);
        }
        if (isset($this->cpuOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CPU_OPTIONS, $this->cpuOptions, 21);
        }
        if (isset($this->capacityBlockId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_ID, $this->capacityBlockId, 22);
        }
        if (isset($this->capacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_ID, $this->capacityReservationId, 23);
        }
        if (isset($this->capacityReservationSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_RESERVATION_SPECIFICATION, $this->capacityReservationSpecification, 24);
        }
        if (isset($this->hibernationOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_HIBERNATION_OPTIONS, $this->hibernationOptions, 25);
        }
        if (isset($this->licenses)) {
            $serializer->serializeList(self::$SCHEMA_LICENSES, $this->licenses, 26);
        }
        if (isset($this->metadataOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_METADATA_OPTIONS, $this->metadataOptions, 27);
        }
        if (isset($this->enclaveOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ENCLAVE_OPTIONS, $this->enclaveOptions, 28);
        }
        if (isset($this->bootMode)) {
            $serializer->serializeString(self::$SCHEMA_BOOT_MODE, $this->bootMode->value, 29);
        }
        if (isset($this->platformDetails)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM_DETAILS, $this->platformDetails, 30);
        }
        if (isset($this->usageOperation)) {
            $serializer->serializeString(self::$SCHEMA_USAGE_OPERATION, $this->usageOperation, 31);
        }
        if (isset($this->usageOperationUpdateTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_USAGE_OPERATION_UPDATE_TIME, $this->usageOperationUpdateTime, 32);
        }
        if (isset($this->privateDnsNameOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_PRIVATE_DNS_NAME_OPTIONS, $this->privateDnsNameOptions, 33);
        }
        if (isset($this->ipv6Address)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_ADDRESS, $this->ipv6Address, 34);
        }
        if (isset($this->tpmSupport)) {
            $serializer->serializeString(self::$SCHEMA_TPM_SUPPORT, $this->tpmSupport, 35);
        }
        if (isset($this->maintenanceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_MAINTENANCE_OPTIONS, $this->maintenanceOptions, 36);
        }
        if (isset($this->currentInstanceBootMode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENT_INSTANCE_BOOT_MODE, $this->currentInstanceBootMode->value, 37);
        }
        if (isset($this->networkPerformanceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_PERFORMANCE_OPTIONS, $this->networkPerformanceOptions, 38);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 39);
        }
        if (isset($this->secondaryInterfaces)) {
            $serializer->serializeList(self::$SCHEMA_SECONDARY_INTERFACES, $this->secondaryInterfaces, 40);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 41);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 42);
        }
        if (isset($this->state)) {
            $serializer->serializeStruct(self::$SCHEMA_STATE, $this->state, 43);
        }
        if (isset($this->privateDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_NAME, $this->privateDnsName, 44);
        }
        if (isset($this->publicDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_DNS_NAME, $this->publicDnsName, 45);
        }
        if (isset($this->stateTransitionReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_TRANSITION_REASON, $this->stateTransitionReason, 46);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 47);
        }
        if (isset($this->amiLaunchIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_AMI_LAUNCH_INDEX, $this->amiLaunchIndex, 48);
        }
        if (isset($this->productCodes)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_CODES, $this->productCodes, 49);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 50);
        }
        if (isset($this->launchTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAUNCH_TIME, $this->launchTime, 51);
        }
        if (isset($this->placement)) {
            $serializer->serializeStruct(self::$SCHEMA_PLACEMENT, $this->placement, 52);
        }
        if (isset($this->kernelId)) {
            $serializer->serializeString(self::$SCHEMA_KERNEL_ID, $this->kernelId, 53);
        }
        if (isset($this->ramdiskId)) {
            $serializer->serializeString(self::$SCHEMA_RAMDISK_ID, $this->ramdiskId, 54);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform->value, 55);
        }
        if (isset($this->monitoring)) {
            $serializer->serializeStruct(self::$SCHEMA_MONITORING, $this->monitoring, 56);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 57);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 58);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 59);
        }
        if (isset($this->publicIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP_ADDRESS, $this->publicIpAddress, 60);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->architecture,
            1 => $this->blockDeviceMappings,
            2 => $this->clientToken,
            3 => $this->ebsOptimized,
            4 => $this->enaSupport,
            5 => $this->hypervisor,
            6 => $this->iamInstanceProfile,
            7 => $this->instanceLifecycle,
            8 => $this->elasticGpuAssociations,
            9 => $this->elasticInferenceAcceleratorAssociations,
            10 => $this->networkInterfaces,
            11 => $this->outpostArn,
            12 => $this->rootDeviceName,
            13 => $this->rootDeviceType,
            14 => $this->securityGroups,
            15 => $this->sourceDestCheck,
            16 => $this->spotInstanceRequestId,
            17 => $this->sriovNetSupport,
            18 => $this->stateReason,
            19 => $this->tags,
            20 => $this->virtualizationType,
            21 => $this->cpuOptions,
            22 => $this->capacityBlockId,
            23 => $this->capacityReservationId,
            24 => $this->capacityReservationSpecification,
            25 => $this->hibernationOptions,
            26 => $this->licenses,
            27 => $this->metadataOptions,
            28 => $this->enclaveOptions,
            29 => $this->bootMode,
            30 => $this->platformDetails,
            31 => $this->usageOperation,
            32 => $this->usageOperationUpdateTime,
            33 => $this->privateDnsNameOptions,
            34 => $this->ipv6Address,
            35 => $this->tpmSupport,
            36 => $this->maintenanceOptions,
            37 => $this->currentInstanceBootMode,
            38 => $this->networkPerformanceOptions,
            39 => $this->operator,
            40 => $this->secondaryInterfaces,
            41 => $this->instanceId,
            42 => $this->imageId,
            43 => $this->state,
            44 => $this->privateDnsName,
            45 => $this->publicDnsName,
            46 => $this->stateTransitionReason,
            47 => $this->keyName,
            48 => $this->amiLaunchIndex,
            49 => $this->productCodes,
            50 => $this->instanceType,
            51 => $this->launchTime,
            52 => $this->placement,
            53 => $this->kernelId,
            54 => $this->ramdiskId,
            55 => $this->platform,
            56 => $this->monitoring,
            57 => $this->subnetId,
            58 => $this->vpcId,
            59 => $this->privateIpAddress,
            60 => $this->publicIpAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->architecture,
            $this->blockDeviceMappings,
            $this->clientToken,
            $this->ebsOptimized,
            $this->enaSupport,
            $this->hypervisor,
            $this->iamInstanceProfile,
            $this->instanceLifecycle,
            $this->elasticGpuAssociations,
            $this->elasticInferenceAcceleratorAssociations,
            $this->networkInterfaces,
            $this->outpostArn,
            $this->rootDeviceName,
            $this->rootDeviceType,
            $this->securityGroups,
            $this->sourceDestCheck,
            $this->spotInstanceRequestId,
            $this->sriovNetSupport,
            $this->stateReason,
            $this->tags,
            $this->virtualizationType,
            $this->cpuOptions,
            $this->capacityBlockId,
            $this->capacityReservationId,
            $this->capacityReservationSpecification,
            $this->hibernationOptions,
            $this->licenses,
            $this->metadataOptions,
            $this->enclaveOptions,
            $this->bootMode,
            $this->platformDetails,
            $this->usageOperation,
            $this->usageOperationUpdateTime,
            $this->privateDnsNameOptions,
            $this->ipv6Address,
            $this->tpmSupport,
            $this->maintenanceOptions,
            $this->currentInstanceBootMode,
            $this->networkPerformanceOptions,
            $this->operator,
            $this->secondaryInterfaces,
            $this->instanceId,
            $this->imageId,
            $this->state,
            $this->privateDnsName,
            $this->publicDnsName,
            $this->stateTransitionReason,
            $this->keyName,
            $this->amiLaunchIndex,
            $this->productCodes,
            $this->instanceType,
            $this->launchTime,
            $this->placement,
            $this->kernelId,
            $this->ramdiskId,
            $this->platform,
            $this->monitoring,
            $this->subnetId,
            $this->vpcId,
            $this->privateIpAddress,
            $this->publicIpAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
