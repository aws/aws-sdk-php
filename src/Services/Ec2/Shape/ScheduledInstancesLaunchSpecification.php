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
 * Describes the launch specification for a Scheduled Instance. If you are launching the Scheduled Instance in EC2-VPC,
 * you must specify the ID of the subnet. You can specify the subnet using either SubnetId or NetworkInterface.
 *
 * @sensitive Contains sensitive data. Do not log.
 */
final class ScheduledInstancesLaunchSpecification implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ScheduledInstancesLaunchSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_IAM_INSTANCE_PROFILE;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_MONITORING;
    private static Schema $SCHEMA_NETWORK_INTERFACES;
    private static Schema $SCHEMA_PLACEMENT;
    private static Schema $SCHEMA_RAMDISK_ID;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_USER_DATA;

    /**
     * @param ?string $imageId The ID of the Amazon Machine Image (AMI).
     * @param list<\Aws\Services\Ec2\Shape\ScheduledInstancesBlockDeviceMapping>|null $blockDeviceMappings
     * @param ?bool $ebsOptimized Indicates whether the instances are optimized for EBS I/O. This optimization provides
     *        dedicated throughput to Amazon EBS and an optimized configuration stack to provide optimal EBS I/O
     * performance. This
     *        optimization isn't available with all instance types. Additional usage charges apply when using an
     * EBS-optimized
     *        instance. Default: false
     * @param ?ScheduledInstancesIamInstanceProfile $iamInstanceProfile The IAM instance profile.
     * @param ?string $instanceType The instance type.
     * @param ?string $kernelId The ID of the kernel.
     * @param ?string $keyName The name of the key pair.
     * @param ?ScheduledInstancesMonitoring $monitoring Enable or disable monitoring for the instances.
     * @param list<\Aws\Services\Ec2\Shape\ScheduledInstancesNetworkInterface>|null $networkInterfaces
     * @param ?ScheduledInstancesPlacement $placement The placement information.
     * @param ?string $ramdiskId The ID of the RAM disk.
     * @param list<string>|null $securityGroupIds
     * @param ?string $subnetId The ID of the subnet in which to launch the instances.
     * @param ?string $userData The base64-encoded MIME user data.
     */
    public function __construct(
        public readonly ?string $imageId = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?bool $ebsOptimized = null,
        public readonly ?ScheduledInstancesIamInstanceProfile $iamInstanceProfile = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $kernelId = null,
        public readonly ?string $keyName = null,
        public readonly ?ScheduledInstancesMonitoring $monitoring = null,
        public readonly ?array $networkInterfaces = null,
        public readonly ?ScheduledInstancesPlacement $placement = null,
        public readonly ?string $ramdiskId = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $userData = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::scheduledInstancesLaunchSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_ID = $m[0];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[1];
        self::$SCHEMA_EBS_OPTIMIZED = $m[2];
        self::$SCHEMA_IAM_INSTANCE_PROFILE = $m[3];
        self::$SCHEMA_INSTANCE_TYPE = $m[4];
        self::$SCHEMA_KERNEL_ID = $m[5];
        self::$SCHEMA_KEY_NAME = $m[6];
        self::$SCHEMA_MONITORING = $m[7];
        self::$SCHEMA_NETWORK_INTERFACES = $m[8];
        self::$SCHEMA_PLACEMENT = $m[9];
        self::$SCHEMA_RAMDISK_ID = $m[10];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[11];
        self::$SCHEMA_SUBNET_ID = $m[12];
        self::$SCHEMA_USER_DATA = $m[13];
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
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 0);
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
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 4);
        }
        if (isset($this->kernelId)) {
            $serializer->serializeString(self::$SCHEMA_KERNEL_ID, $this->kernelId, 5);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 6);
        }
        if (isset($this->monitoring)) {
            $serializer->serializeStruct(self::$SCHEMA_MONITORING, $this->monitoring, 7);
        }
        if (isset($this->networkInterfaces)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_INTERFACES, $this->networkInterfaces, 8);
        }
        if (isset($this->placement)) {
            $serializer->serializeStruct(self::$SCHEMA_PLACEMENT, $this->placement, 9);
        }
        if (isset($this->ramdiskId)) {
            $serializer->serializeString(self::$SCHEMA_RAMDISK_ID, $this->ramdiskId, 10);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 11);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 12);
        }
        if (isset($this->userData)) {
            $serializer->serializeString(self::$SCHEMA_USER_DATA, $this->userData, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageId,
            1 => $this->blockDeviceMappings,
            2 => $this->ebsOptimized,
            3 => $this->iamInstanceProfile,
            4 => $this->instanceType,
            5 => $this->kernelId,
            6 => $this->keyName,
            7 => $this->monitoring,
            8 => $this->networkInterfaces,
            9 => $this->placement,
            10 => $this->ramdiskId,
            11 => $this->securityGroupIds,
            12 => $this->subnetId,
            13 => $this->userData,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageId,
            $this->blockDeviceMappings,
            $this->ebsOptimized,
            $this->iamInstanceProfile,
            $this->instanceType,
            $this->kernelId,
            $this->keyName,
            $this->monitoring,
            $this->networkInterfaces,
            $this->placement,
            $this->ramdiskId,
            $this->securityGroupIds,
            $this->subnetId,
            $this->userData
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
