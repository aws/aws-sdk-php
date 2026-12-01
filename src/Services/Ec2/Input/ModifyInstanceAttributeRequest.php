<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeBooleanValue;
use Aws\Services\Ec2\Shape\AttributeValue;
use Aws\Services\Ec2\Shape\EnclaveOptionsRequest;
use Aws\Services\Ec2\Shape\InstanceAttributeName;
use Aws\Services\Ec2\Shape\SecureBlobAttributeValue;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ModifyInstanceAttributeRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyInstanceAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_SOURCE_DEST_CHECK;
    private static Schema $SCHEMA_ENCLAVE_OPTIONS;
    private static Schema $SCHEMA_DISABLE_API_STOP;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ATTRIBUTE;
    private static Schema $SCHEMA_VALUE;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_DISABLE_API_TERMINATION;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_KERNEL;
    private static Schema $SCHEMA_RAMDISK;
    private static Schema $SCHEMA_USER_DATA;
    private static Schema $SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_SRIOV_NET_SUPPORT;
    private static Schema $SCHEMA_ENA_SUPPORT;

    public readonly ?InstanceAttributeName $attribute;

    /**
     * @param ?string $instanceId The ID of the instance.
     * @param ?AttributeBooleanValue $sourceDestCheck Enable or disable source/destination checks, which ensure that the
     *        instance is either the source or the destination of any traffic that it receives. If the value is true,
     *        source/destination checks are enabled; otherwise, they are disabled. The default value is true. You must
     * disable
     *        source/destination checks if the instance runs services such as network address translation, routing, or
     * firewalls.
     * @param ?EnclaveOptionsRequest $enclaveOptions Enables or disables the instance for Amazon Web Services Nitro
     *        Enclaves. For more information, see the Amazon Web Services Nitro Enclaves User Guide.
     * @param ?AttributeBooleanValue $disableApiStop Indicates whether an instance is enabled for stop protection. For more
     *        information, see Enable stop protection for your instance.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?InstanceAttributeName $attribute The name of the attribute to modify. When changing the instance type: If the
     *        original instance type is configured for configurable bandwidth, and the desired instance type doesn't support
     *        configurable bandwidth, first set the existing bandwidth configuration to default using the
     *        ModifyInstanceNetworkPerformanceOptions operation. You can modify the following attributes only:
     *        disableApiTermination | instanceType | kernel | ramdisk | instanceInitiatedShutdownBehavior |
     * blockDeviceMapping |
     *        userData | sourceDestCheck | groupSet | ebsOptimized | sriovNetSupport | enaSupport | nvmeSupport |
     * disableApiStop |
     *        enclaveOptions
     * @param ?string $value A new value for the attribute. Use only with the kernel, ramdisk, userData,
     *        disableApiTermination, or instanceInitiatedShutdownBehavior attribute.
     * @param list<\Aws\Services\Ec2\Shape\InstanceBlockDeviceMappingSpecification>|null $blockDeviceMappings
     * @param ?AttributeBooleanValue $disableApiTermination Enable or disable termination protection for the instance. If
     *        the value is true, you can't terminate the instance using the Amazon EC2 console, command line interface, or
     * API. You
     *        can't enable termination protection for Spot Instances.
     * @param ?AttributeValue $instanceType Changes the instance type to the specified value. For more information, see
     *        Instance types in the Amazon EC2 User Guide. If the instance type is not valid, the error returned is
     *        InvalidInstanceAttributeValue.
     * @param ?AttributeValue $kernel Changes the instance's kernel to the specified value. We recommend that you use
     *        PV-GRUB instead of kernels and RAM disks. For more information, see PV-GRUB.
     * @param ?AttributeValue $ramdisk Changes the instance's RAM disk to the specified value. We recommend that you use
     *        PV-GRUB instead of kernels and RAM disks. For more information, see PV-GRUB.
     * @param ?SecureBlobAttributeValue $userData Changes the instance's user data to the specified value. User data must be
     *        base64-encoded. Depending on the tool or SDK that you're using, the base64-encoding might be performed for
     * you. For
     *        more information, see Work with instance user data.
     * @param ?AttributeValue $instanceInitiatedShutdownBehavior Specifies whether an instance stops or terminates when you
     *        initiate shutdown from the instance (using the operating system command for system shutdown).
     * @param list<string>|null $groups
     * @param ?AttributeBooleanValue $ebsOptimized Specifies whether the instance is optimized for Amazon EBS I/O. This
     *        optimization provides dedicated throughput to Amazon EBS and an optimized configuration stack to provide
     * optimal EBS
     *        I/O performance. This optimization isn't available with all instance types. Additional usage charges apply
     * when using
     *        an EBS Optimized instance.
     * @param ?AttributeValue $sriovNetSupport Set to simple to enable enhanced networking with the Intel 82599 Virtual
     *        Function interface for the instance. There is no way to disable enhanced networking with the Intel 82599
     * Virtual
     *        Function interface at this time. This option is supported only for HVM instances. Specifying this option with
     * a PV
     *        instance can make it unreachable.
     * @param ?AttributeBooleanValue $enaSupport Set to true to enable enhanced networking with ENA for the instance. This
     *        option is supported only for HVM instances. Specifying this option with a PV instance can make it unreachable.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?AttributeBooleanValue $sourceDestCheck = null,
        public readonly ?EnclaveOptionsRequest $enclaveOptions = null,
        public readonly ?AttributeBooleanValue $disableApiStop = null,
        public readonly ?bool $dryRun = null,
        InstanceAttributeName|string|null $attribute = null,
        /** @sensitive */
        public readonly ?string $value = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?AttributeBooleanValue $disableApiTermination = null,
        public readonly ?AttributeValue $instanceType = null,
        public readonly ?AttributeValue $kernel = null,
        public readonly ?AttributeValue $ramdisk = null,
        public readonly ?SecureBlobAttributeValue $userData = null,
        public readonly ?AttributeValue $instanceInitiatedShutdownBehavior = null,
        public readonly ?array $groups = null,
        public readonly ?AttributeBooleanValue $ebsOptimized = null,
        public readonly ?AttributeValue $sriovNetSupport = null,
        public readonly ?AttributeBooleanValue $enaSupport = null
    ) {
        $this->attribute = $attribute === null || $attribute instanceof InstanceAttributeName ? $attribute : InstanceAttributeName::fromValue($attribute);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyInstanceAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_SOURCE_DEST_CHECK = $m[1];
        self::$SCHEMA_ENCLAVE_OPTIONS = $m[2];
        self::$SCHEMA_DISABLE_API_STOP = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_ATTRIBUTE = $m[5];
        self::$SCHEMA_VALUE = $m[6];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[7];
        self::$SCHEMA_DISABLE_API_TERMINATION = $m[8];
        self::$SCHEMA_INSTANCE_TYPE = $m[9];
        self::$SCHEMA_KERNEL = $m[10];
        self::$SCHEMA_RAMDISK = $m[11];
        self::$SCHEMA_USER_DATA = $m[12];
        self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR = $m[13];
        self::$SCHEMA_GROUPS = $m[14];
        self::$SCHEMA_EBS_OPTIMIZED = $m[15];
        self::$SCHEMA_SRIOV_NET_SUPPORT = $m[16];
        self::$SCHEMA_ENA_SUPPORT = $m[17];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->sourceDestCheck)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_DEST_CHECK, $this->sourceDestCheck, 1);
        }
        if (isset($this->enclaveOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ENCLAVE_OPTIONS, $this->enclaveOptions, 2);
        }
        if (isset($this->disableApiStop)) {
            $serializer->serializeStruct(self::$SCHEMA_DISABLE_API_STOP, $this->disableApiStop, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->attribute)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE, $this->attribute->value, 5);
        }
        if (isset($this->value)) {
            $serializer->serializeString(self::$SCHEMA_VALUE, $this->value, 6);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 7);
        }
        if (isset($this->disableApiTermination)) {
            $serializer->serializeStruct(self::$SCHEMA_DISABLE_API_TERMINATION, $this->disableApiTermination, 8);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 9);
        }
        if (isset($this->kernel)) {
            $serializer->serializeStruct(self::$SCHEMA_KERNEL, $this->kernel, 10);
        }
        if (isset($this->ramdisk)) {
            $serializer->serializeStruct(self::$SCHEMA_RAMDISK, $this->ramdisk, 11);
        }
        if (isset($this->userData)) {
            $serializer->serializeStruct(self::$SCHEMA_USER_DATA, $this->userData, 12);
        }
        if (isset($this->instanceInitiatedShutdownBehavior)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR, $this->instanceInitiatedShutdownBehavior, 13);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 14);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeStruct(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 15);
        }
        if (isset($this->sriovNetSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_SRIOV_NET_SUPPORT, $this->sriovNetSupport, 16);
        }
        if (isset($this->enaSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_ENA_SUPPORT, $this->enaSupport, 17);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->sourceDestCheck,
            2 => $this->enclaveOptions,
            3 => $this->disableApiStop,
            4 => $this->dryRun,
            5 => $this->attribute,
            6 => $this->value,
            7 => $this->blockDeviceMappings,
            8 => $this->disableApiTermination,
            9 => $this->instanceType,
            10 => $this->kernel,
            11 => $this->ramdisk,
            12 => $this->userData,
            13 => $this->instanceInitiatedShutdownBehavior,
            14 => $this->groups,
            15 => $this->ebsOptimized,
            16 => $this->sriovNetSupport,
            17 => $this->enaSupport,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->sourceDestCheck,
            $this->enclaveOptions,
            $this->disableApiStop,
            $this->dryRun,
            $this->attribute,
            $this->value,
            $this->blockDeviceMappings,
            $this->disableApiTermination,
            $this->instanceType,
            $this->kernel,
            $this->ramdisk,
            $this->userData,
            $this->instanceInitiatedShutdownBehavior,
            $this->groups,
            $this->ebsOptimized,
            $this->sriovNetSupport,
            $this->enaSupport
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
