<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeValue;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Describes an image attribute.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class ImageAttribute implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageAttribute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_RAMDISK_ID;
    private static Schema $SCHEMA_SRIOV_NET_SUPPORT;
    private static Schema $SCHEMA_BOOT_MODE;
    private static Schema $SCHEMA_TPM_SUPPORT;
    private static Schema $SCHEMA_UEFI_DATA;
    private static Schema $SCHEMA_LAST_LAUNCHED_TIME;
    private static Schema $SCHEMA_IMDS_SUPPORT;
    private static Schema $SCHEMA_DEREGISTRATION_PROTECTION;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_LAUNCH_PERMISSIONS;
    private static Schema $SCHEMA_PRODUCT_CODES;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;

    /**
     * @param ?AttributeValue $description A description for the AMI.
     * @param ?AttributeValue $kernelId The kernel ID.
     * @param ?AttributeValue $ramdiskId The RAM disk ID.
     * @param ?AttributeValue $sriovNetSupport Indicates whether enhanced networking with the Intel 82599 Virtual Function
     *        interface is enabled.
     * @param ?AttributeValue $bootMode The boot mode.
     * @param ?AttributeValue $tpmSupport If the image is configured for NitroTPM support, the value is v2.0.
     * @param ?AttributeValue $uefiData Base64 representation of the non-volatile UEFI variable store. To retrieve the UEFI
     *        data, use the GetInstanceUefiData command. You can inspect and modify the UEFI data by using the
     * python-uefivars tool
     *        on GitHub. For more information, see UEFI Secure Boot for Amazon EC2 instances in the Amazon EC2 User Guide.
     * @param ?AttributeValue $lastLaunchedTime The date and time, in ISO 8601 date-time format, when the AMI was last used
     *        to launch an EC2 instance. When the AMI is used to launch an instance, there is a 24-hour delay before that
     * usage is
     *        reported. lastLaunchedTime data is available starting April 2017.
     * @param ?AttributeValue $imdsSupport If v2.0, it indicates that IMDSv2 is specified in the AMI. Instances launched
     *        from this AMI will have HttpTokens automatically set to required so that, by default, the instance requires
     * that
     *        IMDSv2 is used when requesting instance metadata. In addition, HttpPutResponseHopLimit is set to 2. For more
     *        information, see Configure the AMI in the Amazon EC2 User Guide.
     * @param ?AttributeValue $deregistrationProtection Indicates whether deregistration protection is enabled for the AMI.
     * @param ?string $imageId The ID of the AMI.
     * @param list<\Aws\Services\Ec2\Shape\LaunchPermission>|null $launchPermissions
     * @param list<\Aws\Services\Ec2\Shape\ProductCode>|null $productCodes
     * @param list<\Aws\Services\Ec2\Shape\BlockDeviceMapping>|null $blockDeviceMappings
     */
    public function __construct(
        public readonly ?AttributeValue $description = null,
        public readonly ?AttributeValue $kernelId = null,
        public readonly ?AttributeValue $ramdiskId = null,
        public readonly ?AttributeValue $sriovNetSupport = null,
        public readonly ?AttributeValue $bootMode = null,
        public readonly ?AttributeValue $tpmSupport = null,
        public readonly ?AttributeValue $uefiData = null,
        public readonly ?AttributeValue $lastLaunchedTime = null,
        public readonly ?AttributeValue $imdsSupport = null,
        public readonly ?AttributeValue $deregistrationProtection = null,
        public readonly ?string $imageId = null,
        public readonly ?array $launchPermissions = null,
        public readonly ?array $productCodes = null,
        public readonly ?array $blockDeviceMappings = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageAttribute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_KERNEL_ID = $m[1];
        self::$SCHEMA_RAMDISK_ID = $m[2];
        self::$SCHEMA_SRIOV_NET_SUPPORT = $m[3];
        self::$SCHEMA_BOOT_MODE = $m[4];
        self::$SCHEMA_TPM_SUPPORT = $m[5];
        self::$SCHEMA_UEFI_DATA = $m[6];
        self::$SCHEMA_LAST_LAUNCHED_TIME = $m[7];
        self::$SCHEMA_IMDS_SUPPORT = $m[8];
        self::$SCHEMA_DEREGISTRATION_PROTECTION = $m[9];
        self::$SCHEMA_IMAGE_ID = $m[10];
        self::$SCHEMA_LAUNCH_PERMISSIONS = $m[11];
        self::$SCHEMA_PRODUCT_CODES = $m[12];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[13];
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
        if (isset($this->description)) {
            $serializer->serializeStruct(self::$SCHEMA_DESCRIPTION, $this->description, 0);
        }
        if (isset($this->kernelId)) {
            $serializer->serializeStruct(self::$SCHEMA_KERNEL_ID, $this->kernelId, 1);
        }
        if (isset($this->ramdiskId)) {
            $serializer->serializeStruct(self::$SCHEMA_RAMDISK_ID, $this->ramdiskId, 2);
        }
        if (isset($this->sriovNetSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_SRIOV_NET_SUPPORT, $this->sriovNetSupport, 3);
        }
        if (isset($this->bootMode)) {
            $serializer->serializeStruct(self::$SCHEMA_BOOT_MODE, $this->bootMode, 4);
        }
        if (isset($this->tpmSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_TPM_SUPPORT, $this->tpmSupport, 5);
        }
        if (isset($this->uefiData)) {
            $serializer->serializeStruct(self::$SCHEMA_UEFI_DATA, $this->uefiData, 6);
        }
        if (isset($this->lastLaunchedTime)) {
            $serializer->serializeStruct(self::$SCHEMA_LAST_LAUNCHED_TIME, $this->lastLaunchedTime, 7);
        }
        if (isset($this->imdsSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_IMDS_SUPPORT, $this->imdsSupport, 8);
        }
        if (isset($this->deregistrationProtection)) {
            $serializer->serializeStruct(self::$SCHEMA_DEREGISTRATION_PROTECTION, $this->deregistrationProtection, 9);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 10);
        }
        if (isset($this->launchPermissions)) {
            $serializer->serializeList(self::$SCHEMA_LAUNCH_PERMISSIONS, $this->launchPermissions, 11);
        }
        if (isset($this->productCodes)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_CODES, $this->productCodes, 12);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->kernelId,
            2 => $this->ramdiskId,
            3 => $this->sriovNetSupport,
            4 => $this->bootMode,
            5 => $this->tpmSupport,
            6 => $this->uefiData,
            7 => $this->lastLaunchedTime,
            8 => $this->imdsSupport,
            9 => $this->deregistrationProtection,
            10 => $this->imageId,
            11 => $this->launchPermissions,
            12 => $this->productCodes,
            13 => $this->blockDeviceMappings,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->description,
            $this->kernelId,
            $this->ramdiskId,
            $this->sriovNetSupport,
            $this->bootMode,
            $this->tpmSupport,
            $this->uefiData,
            $this->lastLaunchedTime,
            $this->imdsSupport,
            $this->deregistrationProtection,
            $this->imageId,
            $this->launchPermissions,
            $this->productCodes,
            $this->blockDeviceMappings
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
