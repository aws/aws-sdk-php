<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityReservationSpecification;
use Aws\Services\Ec2\Shape\CpuOptionsRequest;
use Aws\Services\Ec2\Shape\CreditSpecificationRequest;
use Aws\Services\Ec2\Shape\EnclaveOptionsRequest;
use Aws\Services\Ec2\Shape\HibernationOptionsRequest;
use Aws\Services\Ec2\Shape\IamInstanceProfileSpecification;
use Aws\Services\Ec2\Shape\InstanceMaintenanceOptionsRequest;
use Aws\Services\Ec2\Shape\InstanceMarketOptionsRequest;
use Aws\Services\Ec2\Shape\InstanceMetadataOptionsRequest;
use Aws\Services\Ec2\Shape\InstanceNetworkPerformanceOptionsRequest;
use Aws\Services\Ec2\Shape\InstanceType;
use Aws\Services\Ec2\Shape\LaunchTemplateSpecification;
use Aws\Services\Ec2\Shape\OperatorRequest;
use Aws\Services\Ec2\Shape\Placement;
use Aws\Services\Ec2\Shape\PrivateDnsNameOptionsRequest;
use Aws\Services\Ec2\Shape\RunInstancesMonitoringEnabled;
use Aws\Services\Ec2\Shape\ShutdownBehavior;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class RunInstancesRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RunInstancesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAX_COUNT;
    private static Schema $SCHEMA_MIN_COUNT;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_IPV6_ADDRESS_COUNT;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_MONITORING;
    private static Schema $SCHEMA_PLACEMENT;
    private static Schema $SCHEMA_RAMDISK_ID;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_SECURITY_GROUPS;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_USER_DATA;
    private static Schema $SCHEMA_ELASTIC_GPU_SPECIFICATION;
    private static Schema $SCHEMA_ELASTIC_INFERENCE_ACCELERATORS;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE;
    private static Schema $SCHEMA_INSTANCE_MARKET_OPTIONS;
    private static Schema $SCHEMA_CREDIT_SPECIFICATION;
    private static Schema $SCHEMA_CPU_OPTIONS;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_SPECIFICATION;
    private static Schema $SCHEMA_HIBERNATION_OPTIONS;
    private static Schema $SCHEMA_LICENSE_SPECIFICATIONS;
    private static Schema $SCHEMA_METADATA_OPTIONS;
    private static Schema $SCHEMA_ENCLAVE_OPTIONS;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME_OPTIONS;
    private static Schema $SCHEMA_MAINTENANCE_OPTIONS;
    private static Schema $SCHEMA_DISABLE_API_STOP;
    private static Schema $SCHEMA_ENABLE_PRIMARY_IPV6;
    private static Schema $SCHEMA_NETWORK_PERFORMANCE_OPTIONS;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_SECONDARY_INTERFACES;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DISABLE_API_TERMINATION;
    private static Schema $SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_ADDITIONAL_INFO;
    private static Schema $SCHEMA_NETWORK_INTERFACES;
    private static Schema $SCHEMA_IAM_INSTANCE_PROFILE;
    private static Schema $SCHEMA_EBS_OPTIMIZED;

    public readonly ?InstanceType $instanceType;
    public readonly ?ShutdownBehavior $instanceInitiatedShutdownBehavior;

    /**
     * @param ?int $maxCount The maximum number of instances to launch. If you specify a value that is more capacity than
     *        Amazon EC2 can launch in the target Availability Zone, Amazon EC2 launches the largest possible number of
     * instances
     *        above the specified minimum count. Constraints: Between 1 and the quota for the specified instance type for
     * your
     *        account for this Region. For more information, see Amazon EC2 instance type quotas.
     * @param ?int $minCount The minimum number of instances to launch. If you specify a value that is more capacity than
     *        Amazon EC2 can provide in the target Availability Zone, Amazon EC2 does not launch any instances. Constraints:
     *        Between 1 and the quota for the specified instance type for your account for this Region. For more
     * information, see
     *        Amazon EC2 instance type quotas.
     * @param list<\Aws\Services\Ec2\Shape\BlockDeviceMapping>|null $blockDeviceMappings
     * @param ?string $imageId The ID of the AMI. An AMI ID is required to launch an instance and must be specified here or
     *        in a launch template.
     * @param ?InstanceType $instanceType The instance type. For more information, see Amazon EC2 Instance Types Guide.
     * @param ?int $ipv6AddressCount The number of IPv6 addresses to associate with the primary network interface. Amazon
     *        EC2 chooses the IPv6 addresses from the range of your subnet. You cannot specify this option and the option to
     * assign
     *        specific IPv6 addresses in the same request. You can specify this option if you've specified a minimum number
     * of
     *        instances to launch. You cannot specify this option and the network interfaces option in the same request.
     * @param list<\Aws\Services\Ec2\Shape\InstanceIpv6Address>|null $ipv6Addresses
     * @param ?string $kernelId The ID of the kernel. We recommend that you use PV-GRUB instead of kernels and RAM disks.
     *        For more information, see PV-GRUB in the Amazon EC2 User Guide.
     * @param ?string $keyName The name of the key pair. For more information, see Create a key pair for your EC2 instance.
     *        If you do not specify a key pair, you can't connect to the instance unless you choose an AMI that is
     * configured to
     *        allow users another way to log in.
     * @param ?RunInstancesMonitoringEnabled $monitoring Specifies whether detailed monitoring is enabled for the instance.
     * @param ?Placement $placement The placement for the instance.
     * @param ?string $ramdiskId The ID of the RAM disk to select. Some kernels require additional drivers at launch. Check
     *        the kernel requirements for information about whether you need to specify a RAM disk. To find kernel
     * requirements, go
     *        to the Amazon Web Services Resource Center and search for the kernel ID. We recommend that you use PV-GRUB
     * instead of
     *        kernels and RAM disks. For more information, see PV-GRUB in the Amazon EC2 User Guide.
     * @param list<string>|null $securityGroupIds
     * @param list<string>|null $securityGroups
     * @param ?string $subnetId The ID of the subnet to launch the instance into. If you specify a network interface, you
     *        must specify any subnets as part of the network interface instead of using this parameter.
     * @param ?string $userData The user data to make available to the instance. User data must be base64-encoded. Depending
     *        on the tool or SDK that you're using, the base64-encoding might be performed for you. For more information,
     * see Run
     *        commands at launch using instance user data.
     * @param list<\Aws\Services\Ec2\Shape\ElasticGpuSpecification>|null $elasticGpuSpecification
     * @param list<\Aws\Services\Ec2\Shape\ElasticInferenceAccelerator>|null $elasticInferenceAccelerators
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?LaunchTemplateSpecification $launchTemplate The launch template. Any additional parameters that you specify
     *        for the new instance overwrite the corresponding parameters included in the launch template.
     * @param ?InstanceMarketOptionsRequest $instanceMarketOptions The market (purchasing) option for the instances. For
     *        RunInstances, persistent Spot Instance requests are only supported when InstanceInterruptionBehavior is set to
     * either
     *        hibernate or stop.
     * @param ?CreditSpecificationRequest $creditSpecification The credit option for CPU usage of the burstable performance
     *        instance. Valid values are standard and unlimited. To change this attribute after launch, use
     *        ModifyInstanceCreditSpecification. For more information, see Burstable performance instances in the Amazon EC2
     * User
     *        Guide. Default: standard (T2 instances) or unlimited (T3/T3a/T4g instances) For T3 instances with host
     * tenancy, only
     *        standard is supported.
     * @param ?CpuOptionsRequest $cpuOptions The CPU options for the instance. For more information, see Optimize CPU
     *        options in the Amazon EC2 User Guide.
     * @param ?CapacityReservationSpecification $capacityReservationSpecification Information about the Capacity Reservation
     *        targeting option. If you do not specify this parameter, the instance's Capacity Reservation preference
     * defaults to
     *        open, which enables it to run in any open Capacity Reservation that has matching attributes (instance type,
     * platform,
     *        Availability Zone, and tenancy).
     * @param ?HibernationOptionsRequest $hibernationOptions Indicates whether an instance is enabled for hibernation. This
     *        parameter is valid only if the instance meets the hibernation prerequisites. For more information, see
     * Hibernate your
     *        Amazon EC2 instance in the Amazon EC2 User Guide. You can't enable hibernation and Amazon Web Services Nitro
     * Enclaves
     *        on the same instance.
     * @param list<\Aws\Services\Ec2\Shape\LicenseConfigurationRequest>|null $licenseSpecifications
     * @param ?InstanceMetadataOptionsRequest $metadataOptions The metadata options for the instance. For more information,
     *        see Configure the Instance Metadata Service options.
     * @param ?EnclaveOptionsRequest $enclaveOptions Indicates whether the instance is enabled for Amazon Web Services Nitro
     *        Enclaves. For more information, see Amazon Web Services Nitro Enclaves User Guide. You can't enable Amazon Web
     *        Services Nitro Enclaves and hibernation on the same instance.
     * @param ?PrivateDnsNameOptionsRequest $privateDnsNameOptions The options for the instance hostname. The default values
     *        are inherited from the subnet. Applies only if creating a network interface, not attaching an existing one.
     * @param ?InstanceMaintenanceOptionsRequest $maintenanceOptions The maintenance and recovery options for the instance.
     * @param ?bool $disableApiStop Indicates whether an instance is enabled for stop protection. For more information, see
     *        Enable stop protection for your EC2 instances.
     * @param ?bool $enablePrimaryIpv6 If you’re launching an instance into a dual-stack or IPv6-only subnet, you can
     *        enable assigning a primary IPv6 address. A primary IPv6 address is an IPv6 GUA address associated with an ENI
     * that
     *        you have enabled to use a primary IPv6 address. Use this option if an instance relies on its IPv6 address not
     *        changing. When you launch the instance, Amazon Web Services will automatically assign an IPv6 address
     * associated with
     *        the ENI attached to your instance to be the primary IPv6 address. Once you enable an IPv6 GUA address to be a
     * primary
     *        IPv6, you cannot disable it. When you enable an IPv6 GUA address to be a primary IPv6, the first IPv6 GUA will
     * be
     *        made the primary IPv6 address until the instance is terminated or the network interface is detached. If you
     * have
     *        multiple IPv6 addresses associated with an ENI attached to your instance and you enable a primary IPv6
     * address, the
     *        first IPv6 GUA address associated with the ENI becomes the primary IPv6 address.
     * @param ?InstanceNetworkPerformanceOptionsRequest $networkPerformanceOptions Contains settings for the network
     *        performance options for the instance.
     * @param ?OperatorRequest $operator Reserved for internal use.
     * @param list<\Aws\Services\Ec2\Shape\InstanceSecondaryInterfaceSpecificationRequest>|null $secondaryInterfaces
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $disableApiTermination Indicates whether termination protection is enabled for the instance. The default
     *        is false, which means that you can terminate the instance using the Amazon EC2 console, command line tools, or
     * API.
     *        You can enable termination protection when you launch an instance, while the instance is running, or while the
     *        instance is stopped.
     * @param ?ShutdownBehavior $instanceInitiatedShutdownBehavior Indicates whether an instance stops or terminates when
     *        you initiate shutdown from the instance (using the operating system command for system shutdown). Default:
     * stop
     * @param ?string $privateIpAddress The primary IPv4 address. You must specify a value from the IPv4 address range of
     *        the subnet. Only one private IP address can be designated as primary. You can't specify this option if you've
     *        specified the option to designate a private IP address as the primary IP address in a network interface
     *        specification. You cannot specify this option if you're launching more than one instance in the request. You
     * cannot
     *        specify this option and the network interfaces option in the same request.
     * @param ?string $clientToken Unique, case-sensitive identifier you provide to ensure the idempotency of the request.
     *        If you do not specify a client token, a randomly generated token is used for the request to ensure
     * idempotency. For
     *        more information, see Ensuring idempotency in Amazon EC2 API requests. Constraints: Maximum 64 ASCII
     * characters
     * @param ?string $additionalInfo Reserved.
     * @param list<\Aws\Services\Ec2\Shape\InstanceNetworkInterfaceSpecification>|null $networkInterfaces
     * @param ?IamInstanceProfileSpecification $iamInstanceProfile The name or Amazon Resource Name (ARN) of an IAM instance
     *        profile.
     * @param ?bool $ebsOptimized Indicates whether the instance is optimized for Amazon EBS I/O. This optimization provides
     *        dedicated throughput to Amazon EBS and an optimized configuration stack to provide optimal Amazon EBS I/O
     *        performance. This optimization isn't available with all instance types. Additional usage charges apply when
     * using an
     *        EBS-optimized instance. Default: false
     */
    public function __construct(
        public readonly ?int $maxCount = null,
        public readonly ?int $minCount = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?string $imageId = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?int $ipv6AddressCount = null,
        public readonly ?array $ipv6Addresses = null,
        public readonly ?string $kernelId = null,
        public readonly ?string $keyName = null,
        public readonly ?RunInstancesMonitoringEnabled $monitoring = null,
        public readonly ?Placement $placement = null,
        public readonly ?string $ramdiskId = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?array $securityGroups = null,
        public readonly ?string $subnetId = null,
        /** @sensitive */
        public readonly ?string $userData = null,
        /** @deprecated */
        public readonly ?array $elasticGpuSpecification = null,
        /** @deprecated */
        public readonly ?array $elasticInferenceAccelerators = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?LaunchTemplateSpecification $launchTemplate = null,
        public readonly ?InstanceMarketOptionsRequest $instanceMarketOptions = null,
        public readonly ?CreditSpecificationRequest $creditSpecification = null,
        public readonly ?CpuOptionsRequest $cpuOptions = null,
        public readonly ?CapacityReservationSpecification $capacityReservationSpecification = null,
        public readonly ?HibernationOptionsRequest $hibernationOptions = null,
        public readonly ?array $licenseSpecifications = null,
        public readonly ?InstanceMetadataOptionsRequest $metadataOptions = null,
        public readonly ?EnclaveOptionsRequest $enclaveOptions = null,
        public readonly ?PrivateDnsNameOptionsRequest $privateDnsNameOptions = null,
        public readonly ?InstanceMaintenanceOptionsRequest $maintenanceOptions = null,
        public readonly ?bool $disableApiStop = null,
        public readonly ?bool $enablePrimaryIpv6 = null,
        public readonly ?InstanceNetworkPerformanceOptionsRequest $networkPerformanceOptions = null,
        public readonly ?OperatorRequest $operator = null,
        public readonly ?array $secondaryInterfaces = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $disableApiTermination = null,
        ShutdownBehavior|string|null $instanceInitiatedShutdownBehavior = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $additionalInfo = null,
        public readonly ?array $networkInterfaces = null,
        public readonly ?IamInstanceProfileSpecification $iamInstanceProfile = null,
        public readonly ?bool $ebsOptimized = null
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
        $s = Schemas::runInstancesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAX_COUNT = $m[0];
        self::$SCHEMA_MIN_COUNT = $m[1];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[2];
        self::$SCHEMA_IMAGE_ID = $m[3];
        self::$SCHEMA_INSTANCE_TYPE = $m[4];
        self::$SCHEMA_IPV6_ADDRESS_COUNT = $m[5];
        self::$SCHEMA_IPV6_ADDRESSES = $m[6];
        self::$SCHEMA_KERNEL_ID = $m[7];
        self::$SCHEMA_KEY_NAME = $m[8];
        self::$SCHEMA_MONITORING = $m[9];
        self::$SCHEMA_PLACEMENT = $m[10];
        self::$SCHEMA_RAMDISK_ID = $m[11];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[12];
        self::$SCHEMA_SECURITY_GROUPS = $m[13];
        self::$SCHEMA_SUBNET_ID = $m[14];
        self::$SCHEMA_USER_DATA = $m[15];
        self::$SCHEMA_ELASTIC_GPU_SPECIFICATION = $m[16];
        self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATORS = $m[17];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[18];
        self::$SCHEMA_LAUNCH_TEMPLATE = $m[19];
        self::$SCHEMA_INSTANCE_MARKET_OPTIONS = $m[20];
        self::$SCHEMA_CREDIT_SPECIFICATION = $m[21];
        self::$SCHEMA_CPU_OPTIONS = $m[22];
        self::$SCHEMA_CAPACITY_RESERVATION_SPECIFICATION = $m[23];
        self::$SCHEMA_HIBERNATION_OPTIONS = $m[24];
        self::$SCHEMA_LICENSE_SPECIFICATIONS = $m[25];
        self::$SCHEMA_METADATA_OPTIONS = $m[26];
        self::$SCHEMA_ENCLAVE_OPTIONS = $m[27];
        self::$SCHEMA_PRIVATE_DNS_NAME_OPTIONS = $m[28];
        self::$SCHEMA_MAINTENANCE_OPTIONS = $m[29];
        self::$SCHEMA_DISABLE_API_STOP = $m[30];
        self::$SCHEMA_ENABLE_PRIMARY_IPV6 = $m[31];
        self::$SCHEMA_NETWORK_PERFORMANCE_OPTIONS = $m[32];
        self::$SCHEMA_OPERATOR = $m[33];
        self::$SCHEMA_SECONDARY_INTERFACES = $m[34];
        self::$SCHEMA_DRY_RUN = $m[35];
        self::$SCHEMA_DISABLE_API_TERMINATION = $m[36];
        self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR = $m[37];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[38];
        self::$SCHEMA_CLIENT_TOKEN = $m[39];
        self::$SCHEMA_ADDITIONAL_INFO = $m[40];
        self::$SCHEMA_NETWORK_INTERFACES = $m[41];
        self::$SCHEMA_IAM_INSTANCE_PROFILE = $m[42];
        self::$SCHEMA_EBS_OPTIMIZED = $m[43];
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
        if (isset($this->maxCount)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_COUNT, $this->maxCount, 0);
        }
        if (isset($this->minCount)) {
            $serializer->serializeInteger(self::$SCHEMA_MIN_COUNT, $this->minCount, 1);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 2);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 3);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 4);
        }
        if (isset($this->ipv6AddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_ADDRESS_COUNT, $this->ipv6AddressCount, 5);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 6);
        }
        if (isset($this->kernelId)) {
            $serializer->serializeString(self::$SCHEMA_KERNEL_ID, $this->kernelId, 7);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 8);
        }
        if (isset($this->monitoring)) {
            $serializer->serializeStruct(self::$SCHEMA_MONITORING, $this->monitoring, 9);
        }
        if (isset($this->placement)) {
            $serializer->serializeStruct(self::$SCHEMA_PLACEMENT, $this->placement, 10);
        }
        if (isset($this->ramdiskId)) {
            $serializer->serializeString(self::$SCHEMA_RAMDISK_ID, $this->ramdiskId, 11);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 12);
        }
        if (isset($this->securityGroups)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUPS, $this->securityGroups, 13);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 14);
        }
        if (isset($this->userData)) {
            $serializer->serializeString(self::$SCHEMA_USER_DATA, $this->userData, 15);
        }
        if (isset($this->elasticGpuSpecification)) {
            $serializer->serializeList(self::$SCHEMA_ELASTIC_GPU_SPECIFICATION, $this->elasticGpuSpecification, 16);
        }
        if (isset($this->elasticInferenceAccelerators)) {
            $serializer->serializeList(self::$SCHEMA_ELASTIC_INFERENCE_ACCELERATORS, $this->elasticInferenceAccelerators, 17);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 18);
        }
        if (isset($this->launchTemplate)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE, $this->launchTemplate, 19);
        }
        if (isset($this->instanceMarketOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_MARKET_OPTIONS, $this->instanceMarketOptions, 20);
        }
        if (isset($this->creditSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_CREDIT_SPECIFICATION, $this->creditSpecification, 21);
        }
        if (isset($this->cpuOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CPU_OPTIONS, $this->cpuOptions, 22);
        }
        if (isset($this->capacityReservationSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_RESERVATION_SPECIFICATION, $this->capacityReservationSpecification, 23);
        }
        if (isset($this->hibernationOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_HIBERNATION_OPTIONS, $this->hibernationOptions, 24);
        }
        if (isset($this->licenseSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_LICENSE_SPECIFICATIONS, $this->licenseSpecifications, 25);
        }
        if (isset($this->metadataOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_METADATA_OPTIONS, $this->metadataOptions, 26);
        }
        if (isset($this->enclaveOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ENCLAVE_OPTIONS, $this->enclaveOptions, 27);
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
        if (isset($this->enablePrimaryIpv6)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_PRIMARY_IPV6, $this->enablePrimaryIpv6, 31);
        }
        if (isset($this->networkPerformanceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_PERFORMANCE_OPTIONS, $this->networkPerformanceOptions, 32);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 33);
        }
        if (isset($this->secondaryInterfaces)) {
            $serializer->serializeList(self::$SCHEMA_SECONDARY_INTERFACES, $this->secondaryInterfaces, 34);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 35);
        }
        if (isset($this->disableApiTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DISABLE_API_TERMINATION, $this->disableApiTermination, 36);
        }
        if (isset($this->instanceInitiatedShutdownBehavior)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR, $this->instanceInitiatedShutdownBehavior->value, 37);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 38);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 39);
        }
        if (isset($this->additionalInfo)) {
            $serializer->serializeString(self::$SCHEMA_ADDITIONAL_INFO, $this->additionalInfo, 40);
        }
        if (isset($this->networkInterfaces)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_INTERFACES, $this->networkInterfaces, 41);
        }
        if (isset($this->iamInstanceProfile)) {
            $serializer->serializeStruct(self::$SCHEMA_IAM_INSTANCE_PROFILE, $this->iamInstanceProfile, 42);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 43);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->maxCount,
            1 => $this->minCount,
            2 => $this->blockDeviceMappings,
            3 => $this->imageId,
            4 => $this->instanceType,
            5 => $this->ipv6AddressCount,
            6 => $this->ipv6Addresses,
            7 => $this->kernelId,
            8 => $this->keyName,
            9 => $this->monitoring,
            10 => $this->placement,
            11 => $this->ramdiskId,
            12 => $this->securityGroupIds,
            13 => $this->securityGroups,
            14 => $this->subnetId,
            15 => $this->userData,
            16 => $this->elasticGpuSpecification,
            17 => $this->elasticInferenceAccelerators,
            18 => $this->tagSpecifications,
            19 => $this->launchTemplate,
            20 => $this->instanceMarketOptions,
            21 => $this->creditSpecification,
            22 => $this->cpuOptions,
            23 => $this->capacityReservationSpecification,
            24 => $this->hibernationOptions,
            25 => $this->licenseSpecifications,
            26 => $this->metadataOptions,
            27 => $this->enclaveOptions,
            28 => $this->privateDnsNameOptions,
            29 => $this->maintenanceOptions,
            30 => $this->disableApiStop,
            31 => $this->enablePrimaryIpv6,
            32 => $this->networkPerformanceOptions,
            33 => $this->operator,
            34 => $this->secondaryInterfaces,
            35 => $this->dryRun,
            36 => $this->disableApiTermination,
            37 => $this->instanceInitiatedShutdownBehavior,
            38 => $this->privateIpAddress,
            39 => $this->clientToken,
            40 => $this->additionalInfo,
            41 => $this->networkInterfaces,
            42 => $this->iamInstanceProfile,
            43 => $this->ebsOptimized,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->maxCount,
            $this->minCount,
            $this->blockDeviceMappings,
            $this->imageId,
            $this->instanceType,
            $this->ipv6AddressCount,
            $this->ipv6Addresses,
            $this->kernelId,
            $this->keyName,
            $this->monitoring,
            $this->placement,
            $this->ramdiskId,
            $this->securityGroupIds,
            $this->securityGroups,
            $this->subnetId,
            $this->userData,
            $this->elasticGpuSpecification,
            $this->elasticInferenceAccelerators,
            $this->tagSpecifications,
            $this->launchTemplate,
            $this->instanceMarketOptions,
            $this->creditSpecification,
            $this->cpuOptions,
            $this->capacityReservationSpecification,
            $this->hibernationOptions,
            $this->licenseSpecifications,
            $this->metadataOptions,
            $this->enclaveOptions,
            $this->privateDnsNameOptions,
            $this->maintenanceOptions,
            $this->disableApiStop,
            $this->enablePrimaryIpv6,
            $this->networkPerformanceOptions,
            $this->operator,
            $this->secondaryInterfaces,
            $this->dryRun,
            $this->disableApiTermination,
            $this->instanceInitiatedShutdownBehavior,
            $this->privateIpAddress,
            $this->clientToken,
            $this->additionalInfo,
            $this->networkInterfaces,
            $this->iamInstanceProfile,
            $this->ebsOptimized
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
