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
 * Describes the launch specification for an instance.
 */
final class LaunchSpecification implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_DATA;
    private static Schema $SCHEMA_ADDRESSING_TYPE;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_IAM_INSTANCE_PROFILE;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_NETWORK_INTERFACES;
    private static Schema $SCHEMA_PLACEMENT;
    private static Schema $SCHEMA_RAMDISK_ID;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_SECURITY_GROUPS;
    private static Schema $SCHEMA_MONITORING;

    public readonly ?InstanceType $instanceType;

    /**
     * @param ?string $userData The base64-encoded user data that instances use when starting up. User data is limited to 16
     *        KB.
     * @param ?string $addressingType Deprecated.
     * @param list<\Aws\Services\Ec2\Shape\BlockDeviceMapping>|null $blockDeviceMappings
     * @param ?bool $ebsOptimized Indicates whether the instance is optimized for EBS I/O. This optimization provides
     *        dedicated throughput to Amazon EBS and an optimized configuration stack to provide optimal EBS I/O
     * performance. This
     *        optimization isn't available with all instance types. Additional usage charges apply when using an EBS
     * Optimized
     *        instance. Default: false
     * @param ?IamInstanceProfileSpecification $iamInstanceProfile The IAM instance profile.
     * @param ?string $imageId The ID of the AMI.
     * @param ?InstanceType $instanceType The instance type. Only one instance type can be specified.
     * @param ?string $kernelId The ID of the kernel.
     * @param ?string $keyName The name of the key pair.
     * @param list<\Aws\Services\Ec2\Shape\InstanceNetworkInterfaceSpecification>|null $networkInterfaces
     * @param ?SpotPlacement $placement The placement information for the instance.
     * @param ?string $ramdiskId The ID of the RAM disk.
     * @param ?string $subnetId The ID of the subnet in which to launch the instance.
     * @param list<\Aws\Services\Ec2\Shape\GroupIdentifier>|null $securityGroups
     */
    public function __construct(
        /** @sensitive */
        public readonly ?string $userData = null,
        public readonly ?string $addressingType = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?bool $ebsOptimized = null,
        public readonly ?IamInstanceProfileSpecification $iamInstanceProfile = null,
        public readonly ?string $imageId = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?string $kernelId = null,
        public readonly ?string $keyName = null,
        public readonly ?array $networkInterfaces = null,
        public readonly ?SpotPlacement $placement = null,
        public readonly ?string $ramdiskId = null,
        public readonly ?string $subnetId = null,
        public readonly ?array $securityGroups = null,
        public readonly ?RunInstancesMonitoringEnabled $monitoring = null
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
        $s = Schemas::launchSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_DATA = $m[0];
        self::$SCHEMA_ADDRESSING_TYPE = $m[1];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[2];
        self::$SCHEMA_EBS_OPTIMIZED = $m[3];
        self::$SCHEMA_IAM_INSTANCE_PROFILE = $m[4];
        self::$SCHEMA_IMAGE_ID = $m[5];
        self::$SCHEMA_INSTANCE_TYPE = $m[6];
        self::$SCHEMA_KERNEL_ID = $m[7];
        self::$SCHEMA_KEY_NAME = $m[8];
        self::$SCHEMA_NETWORK_INTERFACES = $m[9];
        self::$SCHEMA_PLACEMENT = $m[10];
        self::$SCHEMA_RAMDISK_ID = $m[11];
        self::$SCHEMA_SUBNET_ID = $m[12];
        self::$SCHEMA_SECURITY_GROUPS = $m[13];
        self::$SCHEMA_MONITORING = $m[14];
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
        if (isset($this->userData)) {
            $serializer->serializeString(self::$SCHEMA_USER_DATA, $this->userData, 0);
        }
        if (isset($this->addressingType)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESSING_TYPE, $this->addressingType, 1);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 2);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 3);
        }
        if (isset($this->iamInstanceProfile)) {
            $serializer->serializeStruct(self::$SCHEMA_IAM_INSTANCE_PROFILE, $this->iamInstanceProfile, 4);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 5);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 6);
        }
        if (isset($this->kernelId)) {
            $serializer->serializeString(self::$SCHEMA_KERNEL_ID, $this->kernelId, 7);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 8);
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
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 12);
        }
        if (isset($this->securityGroups)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUPS, $this->securityGroups, 13);
        }
        if (isset($this->monitoring)) {
            $serializer->serializeStruct(self::$SCHEMA_MONITORING, $this->monitoring, 14);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userData,
            1 => $this->addressingType,
            2 => $this->blockDeviceMappings,
            3 => $this->ebsOptimized,
            4 => $this->iamInstanceProfile,
            5 => $this->imageId,
            6 => $this->instanceType,
            7 => $this->kernelId,
            8 => $this->keyName,
            9 => $this->networkInterfaces,
            10 => $this->placement,
            11 => $this->ramdiskId,
            12 => $this->subnetId,
            13 => $this->securityGroups,
            14 => $this->monitoring,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->userData,
            $this->addressingType,
            $this->blockDeviceMappings,
            $this->ebsOptimized,
            $this->iamInstanceProfile,
            $this->imageId,
            $this->instanceType,
            $this->kernelId,
            $this->keyName,
            $this->networkInterfaces,
            $this->placement,
            $this->ramdiskId,
            $this->subnetId,
            $this->securityGroups,
            $this->monitoring
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
