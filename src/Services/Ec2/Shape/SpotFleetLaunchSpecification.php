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
 * Describes the launch specification for one or more Spot Instances. If you include On-Demand capacity in your fleet
 * request or want to specify an EFA network device, you can't use SpotFleetLaunchSpecification; you must use
 * LaunchTemplateConfig.
 */
final class SpotFleetLaunchSpecification implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotFleetLaunchSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ADDRESSING_TYPE;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_IAM_INSTANCE_PROFILE;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_MONITORING;
    private static Schema $SCHEMA_NETWORK_INTERFACES;
    private static Schema $SCHEMA_PLACEMENT;
    private static Schema $SCHEMA_RAMDISK_ID;
    private static Schema $SCHEMA_SPOT_PRICE;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_USER_DATA;
    private static Schema $SCHEMA_WEIGHTED_CAPACITY;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;
    private static Schema $SCHEMA_SECURITY_GROUPS;

    public readonly ?InstanceType $instanceType;

    /**
     * @param ?string $addressingType Deprecated.
     * @param list<\Aws\Services\Ec2\Shape\BlockDeviceMapping>|null $blockDeviceMappings
     * @param ?bool $ebsOptimized Indicates whether the instances are optimized for EBS I/O. This optimization provides
     *        dedicated throughput to Amazon EBS and an optimized configuration stack to provide optimal EBS I/O
     * performance. This
     *        optimization isn't available with all instance types. Additional usage charges apply when using an EBS
     * Optimized
     *        instance. Default: false
     * @param ?IamInstanceProfileSpecification $iamInstanceProfile The IAM instance profile.
     * @param ?string $imageId The ID of the AMI.
     * @param ?InstanceType $instanceType The instance type.
     * @param ?string $kernelId The ID of the kernel.
     * @param ?string $keyName The name of the key pair.
     * @param ?SpotFleetMonitoring $monitoring Enable or disable monitoring for the instances.
     * @param list<\Aws\Services\Ec2\Shape\InstanceNetworkInterfaceSpecification>|null $networkInterfaces
     * @param ?SpotPlacement $placement The placement information.
     * @param ?string $ramdiskId The ID of the RAM disk. Some kernels require additional drivers at launch. Check the kernel
     *        requirements for information about whether you need to specify a RAM disk. To find kernel requirements, refer
     * to the
     *        Amazon Web Services Resource Center and search for the kernel ID.
     * @param ?string $spotPrice The maximum price per unit hour that you are willing to pay for a Spot Instance. We do not
     *        recommend using this parameter because it can lead to increased interruptions. If you do not specify this
     * parameter,
     *        you will pay the current Spot price. If you specify a maximum price, your instances will be interrupted more
     *        frequently than if you do not specify this parameter.
     * @param ?string $subnetId The IDs of the subnets in which to launch the instances. To specify multiple subnets,
     *        separate them using commas; for example, "subnet-1234abcdeexample1, subnet-0987cdef6example2". If you specify
     * a
     *        network interface, you must specify any subnets as part of the network interface instead of using this
     * parameter.
     * @param ?string $userData The base64-encoded user data that instances use when starting up. User data is limited to 16
     *        KB.
     * @param ?float $weightedCapacity The number of units provided by the specified instance type. These are the same units
     *        that you chose to set the target capacity in terms of instances, or a performance characteristic such as
     * vCPUs,
     *        memory, or I/O. If the target capacity divided by this value is not a whole number, Amazon EC2 rounds the
     * number of
     *        instances to the next whole number. If this value is not specified, the default is 1. When specifying weights,
     * the
     *        price used in the lowestPrice and priceCapacityOptimized allocation strategies is per unit hour (where the
     * instance
     *        price is divided by the specified weight). However, if all the specified weights are above the requested
     *        TargetCapacity, resulting in only 1 instance being launched, the price used is per instance hour.
     * @param list<\Aws\Services\Ec2\Shape\SpotFleetTagSpecification>|null $tagSpecifications
     * @param ?InstanceRequirements $instanceRequirements The attributes for the instance types. When you specify instance
     *        attributes, Amazon EC2 will identify instance types with those attributes. If you specify
     * InstanceRequirements, you
     *        can't specify InstanceType.
     * @param list<\Aws\Services\Ec2\Shape\GroupIdentifier>|null $securityGroups
     */
    public function __construct(
        public readonly ?string $addressingType = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?bool $ebsOptimized = null,
        public readonly ?IamInstanceProfileSpecification $iamInstanceProfile = null,
        public readonly ?string $imageId = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?string $kernelId = null,
        public readonly ?string $keyName = null,
        public readonly ?SpotFleetMonitoring $monitoring = null,
        public readonly ?array $networkInterfaces = null,
        public readonly ?SpotPlacement $placement = null,
        public readonly ?string $ramdiskId = null,
        public readonly ?string $spotPrice = null,
        public readonly ?string $subnetId = null,
        /** @sensitive */
        public readonly ?string $userData = null,
        public readonly ?float $weightedCapacity = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?InstanceRequirements $instanceRequirements = null,
        public readonly ?array $securityGroups = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotFleetLaunchSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ADDRESSING_TYPE = $m[0];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[1];
        self::$SCHEMA_EBS_OPTIMIZED = $m[2];
        self::$SCHEMA_IAM_INSTANCE_PROFILE = $m[3];
        self::$SCHEMA_IMAGE_ID = $m[4];
        self::$SCHEMA_INSTANCE_TYPE = $m[5];
        self::$SCHEMA_KERNEL_ID = $m[6];
        self::$SCHEMA_KEY_NAME = $m[7];
        self::$SCHEMA_MONITORING = $m[8];
        self::$SCHEMA_NETWORK_INTERFACES = $m[9];
        self::$SCHEMA_PLACEMENT = $m[10];
        self::$SCHEMA_RAMDISK_ID = $m[11];
        self::$SCHEMA_SPOT_PRICE = $m[12];
        self::$SCHEMA_SUBNET_ID = $m[13];
        self::$SCHEMA_USER_DATA = $m[14];
        self::$SCHEMA_WEIGHTED_CAPACITY = $m[15];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[16];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[17];
        self::$SCHEMA_SECURITY_GROUPS = $m[18];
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
        if (isset($this->addressingType)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESSING_TYPE, $this->addressingType, 0);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 1);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 2);
        }
        if (isset($this->iamInstanceProfile)) {
            $serializer->serializeStruct(self::$SCHEMA_IAM_INSTANCE_PROFILE, $this->iamInstanceProfile, 3);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 4);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 5);
        }
        if (isset($this->kernelId)) {
            $serializer->serializeString(self::$SCHEMA_KERNEL_ID, $this->kernelId, 6);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 7);
        }
        if (isset($this->monitoring)) {
            $serializer->serializeStruct(self::$SCHEMA_MONITORING, $this->monitoring, 8);
        }
        if (isset($this->networkInterfaces)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_INTERFACES, $this->networkInterfaces, 9);
        }
        if (isset($this->placement)) {
            $serializer->serializeStruct(self::$SCHEMA_PLACEMENT, $this->placement, 10);
        }
        if (isset($this->ramdiskId)) {
            $serializer->serializeString(self::$SCHEMA_RAMDISK_ID, $this->ramdiskId, 11);
        }
        if (isset($this->spotPrice)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_PRICE, $this->spotPrice, 12);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 13);
        }
        if (isset($this->userData)) {
            $serializer->serializeString(self::$SCHEMA_USER_DATA, $this->userData, 14);
        }
        if (isset($this->weightedCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_WEIGHTED_CAPACITY, $this->weightedCapacity, 15);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 16);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 17);
        }
        if (isset($this->securityGroups)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUPS, $this->securityGroups, 18);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->addressingType,
            1 => $this->blockDeviceMappings,
            2 => $this->ebsOptimized,
            3 => $this->iamInstanceProfile,
            4 => $this->imageId,
            5 => $this->instanceType,
            6 => $this->kernelId,
            7 => $this->keyName,
            8 => $this->monitoring,
            9 => $this->networkInterfaces,
            10 => $this->placement,
            11 => $this->ramdiskId,
            12 => $this->spotPrice,
            13 => $this->subnetId,
            14 => $this->userData,
            15 => $this->weightedCapacity,
            16 => $this->tagSpecifications,
            17 => $this->instanceRequirements,
            18 => $this->securityGroups,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->addressingType,
            $this->blockDeviceMappings,
            $this->ebsOptimized,
            $this->iamInstanceProfile,
            $this->imageId,
            $this->instanceType,
            $this->kernelId,
            $this->keyName,
            $this->monitoring,
            $this->networkInterfaces,
            $this->placement,
            $this->ramdiskId,
            $this->spotPrice,
            $this->subnetId,
            $this->userData,
            $this->weightedCapacity,
            $this->tagSpecifications,
            $this->instanceRequirements,
            $this->securityGroups
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
