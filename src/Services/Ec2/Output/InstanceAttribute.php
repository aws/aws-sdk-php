<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeBooleanValue;
use Aws\Services\Ec2\Shape\AttributeValue;
use Aws\Services\Ec2\Shape\EnclaveOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Describes an instance attribute.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class InstanceAttribute implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceAttribute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_DISABLE_API_TERMINATION;
    private static Schema $SCHEMA_ENA_SUPPORT;
    private static Schema $SCHEMA_ENCLAVE_OPTIONS;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_PRODUCT_CODES;
    private static Schema $SCHEMA_RAMDISK_ID;
    private static Schema $SCHEMA_ROOT_DEVICE_NAME;
    private static Schema $SCHEMA_SOURCE_DEST_CHECK;
    private static Schema $SCHEMA_SRIOV_NET_SUPPORT;
    private static Schema $SCHEMA_USER_DATA;
    private static Schema $SCHEMA_DISABLE_API_STOP;
    private static Schema $SCHEMA_GROUPS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\InstanceBlockDeviceMapping>|null $blockDeviceMappings
     * @param ?AttributeBooleanValue $disableApiTermination Indicates whether termination protection is enabled. If the
     *        value is true, you can't terminate the instance using the Amazon EC2 console, command line tools, or API.
     * @param ?AttributeBooleanValue $enaSupport Indicates whether enhanced networking with ENA is enabled.
     * @param ?EnclaveOptions $enclaveOptions Indicates whether the instance is enabled for Amazon Web Services Nitro
     *        Enclaves.
     * @param ?AttributeBooleanValue $ebsOptimized Indicates whether the instance is optimized for Amazon EBS I/O.
     * @param ?string $instanceId The ID of the instance.
     * @param ?AttributeValue $instanceInitiatedShutdownBehavior Indicates whether an instance stops or terminates when you
     *        initiate shutdown from the instance (using the operating system command for system shutdown).
     * @param ?AttributeValue $instanceType The instance type.
     * @param ?AttributeValue $kernelId The kernel ID.
     * @param list<\Aws\Services\Ec2\Shape\ProductCode>|null $productCodes
     * @param ?AttributeValue $ramdiskId The RAM disk ID.
     * @param ?AttributeValue $rootDeviceName The device name of the root device volume (for example, /dev/sda1).
     * @param ?AttributeBooleanValue $sourceDestCheck Indicates whether source/destination checks are enabled.
     * @param ?AttributeValue $sriovNetSupport Indicates whether enhanced networking with the Intel 82599 Virtual Function
     *        interface is enabled.
     * @param ?AttributeValue $userData The user data.
     * @param ?AttributeBooleanValue $disableApiStop Indicates whether stop protection is enabled for the instance.
     * @param list<\Aws\Services\Ec2\Shape\GroupIdentifier>|null $groups
     */
    public function __construct(
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?AttributeBooleanValue $disableApiTermination = null,
        public readonly ?AttributeBooleanValue $enaSupport = null,
        public readonly ?EnclaveOptions $enclaveOptions = null,
        public readonly ?AttributeBooleanValue $ebsOptimized = null,
        public readonly ?string $instanceId = null,
        public readonly ?AttributeValue $instanceInitiatedShutdownBehavior = null,
        public readonly ?AttributeValue $instanceType = null,
        public readonly ?AttributeValue $kernelId = null,
        public readonly ?array $productCodes = null,
        public readonly ?AttributeValue $ramdiskId = null,
        public readonly ?AttributeValue $rootDeviceName = null,
        public readonly ?AttributeBooleanValue $sourceDestCheck = null,
        public readonly ?AttributeValue $sriovNetSupport = null,
        public readonly ?AttributeValue $userData = null,
        public readonly ?AttributeBooleanValue $disableApiStop = null,
        public readonly ?array $groups = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceAttribute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[0];
        self::$SCHEMA_DISABLE_API_TERMINATION = $m[1];
        self::$SCHEMA_ENA_SUPPORT = $m[2];
        self::$SCHEMA_ENCLAVE_OPTIONS = $m[3];
        self::$SCHEMA_EBS_OPTIMIZED = $m[4];
        self::$SCHEMA_INSTANCE_ID = $m[5];
        self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR = $m[6];
        self::$SCHEMA_INSTANCE_TYPE = $m[7];
        self::$SCHEMA_KERNEL_ID = $m[8];
        self::$SCHEMA_PRODUCT_CODES = $m[9];
        self::$SCHEMA_RAMDISK_ID = $m[10];
        self::$SCHEMA_ROOT_DEVICE_NAME = $m[11];
        self::$SCHEMA_SOURCE_DEST_CHECK = $m[12];
        self::$SCHEMA_SRIOV_NET_SUPPORT = $m[13];
        self::$SCHEMA_USER_DATA = $m[14];
        self::$SCHEMA_DISABLE_API_STOP = $m[15];
        self::$SCHEMA_GROUPS = $m[16];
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
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 0);
        }
        if (isset($this->disableApiTermination)) {
            $serializer->serializeStruct(self::$SCHEMA_DISABLE_API_TERMINATION, $this->disableApiTermination, 1);
        }
        if (isset($this->enaSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_ENA_SUPPORT, $this->enaSupport, 2);
        }
        if (isset($this->enclaveOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ENCLAVE_OPTIONS, $this->enclaveOptions, 3);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeStruct(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 4);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 5);
        }
        if (isset($this->instanceInitiatedShutdownBehavior)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR, $this->instanceInitiatedShutdownBehavior, 6);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 7);
        }
        if (isset($this->kernelId)) {
            $serializer->serializeStruct(self::$SCHEMA_KERNEL_ID, $this->kernelId, 8);
        }
        if (isset($this->productCodes)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_CODES, $this->productCodes, 9);
        }
        if (isset($this->ramdiskId)) {
            $serializer->serializeStruct(self::$SCHEMA_RAMDISK_ID, $this->ramdiskId, 10);
        }
        if (isset($this->rootDeviceName)) {
            $serializer->serializeStruct(self::$SCHEMA_ROOT_DEVICE_NAME, $this->rootDeviceName, 11);
        }
        if (isset($this->sourceDestCheck)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_DEST_CHECK, $this->sourceDestCheck, 12);
        }
        if (isset($this->sriovNetSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_SRIOV_NET_SUPPORT, $this->sriovNetSupport, 13);
        }
        if (isset($this->userData)) {
            $serializer->serializeStruct(self::$SCHEMA_USER_DATA, $this->userData, 14);
        }
        if (isset($this->disableApiStop)) {
            $serializer->serializeStruct(self::$SCHEMA_DISABLE_API_STOP, $this->disableApiStop, 15);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->blockDeviceMappings,
            1 => $this->disableApiTermination,
            2 => $this->enaSupport,
            3 => $this->enclaveOptions,
            4 => $this->ebsOptimized,
            5 => $this->instanceId,
            6 => $this->instanceInitiatedShutdownBehavior,
            7 => $this->instanceType,
            8 => $this->kernelId,
            9 => $this->productCodes,
            10 => $this->ramdiskId,
            11 => $this->rootDeviceName,
            12 => $this->sourceDestCheck,
            13 => $this->sriovNetSupport,
            14 => $this->userData,
            15 => $this->disableApiStop,
            16 => $this->groups,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->blockDeviceMappings,
            $this->disableApiTermination,
            $this->enaSupport,
            $this->enclaveOptions,
            $this->ebsOptimized,
            $this->instanceId,
            $this->instanceInitiatedShutdownBehavior,
            $this->instanceType,
            $this->kernelId,
            $this->productCodes,
            $this->ramdiskId,
            $this->rootDeviceName,
            $this->sourceDestCheck,
            $this->sriovNetSupport,
            $this->userData,
            $this->disableApiStop,
            $this->groups
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
