<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ArchitectureValues;
use Aws\Services\Ec2\Shape\BootModeValues;
use Aws\Services\Ec2\Shape\ImdsSupportValues;
use Aws\Services\Ec2\Shape\TpmSupportValues;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Contains the parameters for RegisterImage.
 */
final class RegisterImageRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RegisterImageRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_IMAGE_LOCATION;
    private static Schema $SCHEMA_BILLING_PRODUCTS;
    private static Schema $SCHEMA_BOOT_MODE;
    private static Schema $SCHEMA_TPM_SUPPORT;
    private static Schema $SCHEMA_UEFI_DATA;
    private static Schema $SCHEMA_IMDS_SUPPORT;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ARCHITECTURE;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_RAMDISK_ID;
    private static Schema $SCHEMA_ROOT_DEVICE_NAME;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_VIRTUALIZATION_TYPE;
    private static Schema $SCHEMA_SRIOV_NET_SUPPORT;
    private static Schema $SCHEMA_ENA_SUPPORT;

    public readonly ?BootModeValues $bootMode;
    public readonly ?TpmSupportValues $tpmSupport;
    public readonly ?ImdsSupportValues $imdsSupport;
    public readonly ?ArchitectureValues $architecture;

    /**
     * @param ?string $name A name for your AMI. Constraints: 3-128 alphanumeric characters, parentheses (()), square
     *        brackets ([]), spaces ( ), periods (.), slashes (/), dashes (-), single quotes ('), at-signs (@), or
     * underscores(_)
     * @param ?string $imageLocation The full path to your AMI manifest in Amazon S3 storage. The specified bucket must have
     *        the aws-exec-read canned access control list (ACL) to ensure that it can be accessed by Amazon EC2. For more
     *        information, see Canned ACL in the Amazon S3 Service Developer Guide.
     * @param list<string>|null $billingProducts
     * @param ?BootModeValues $bootMode The boot mode of the AMI. A value of uefi-preferred indicates that the AMI supports
     *        both UEFI and Legacy BIOS. The operating system contained in the AMI must be configured to support the
     * specified boot
     *        mode. For more information, see Instance launch behavior with Amazon EC2 boot modes in the Amazon EC2 User
     * Guide.
     * @param ?TpmSupportValues $tpmSupport Set to v2.0 to enable Trusted Platform Module (TPM) support. For more
     *        information, see NitroTPM in the Amazon EC2 User Guide.
     * @param ?string $uefiData Base64 representation of the non-volatile UEFI variable store. To retrieve the UEFI data,
     *        use the GetInstanceUefiData command. You can inspect and modify the UEFI data by using the python-uefivars
     * tool on
     *        GitHub. For more information, see UEFI Secure Boot for Amazon EC2 instances in the Amazon EC2 User Guide.
     * @param ?ImdsSupportValues $imdsSupport Set to v2.0 to indicate that IMDSv2 is specified in the AMI. Instances
     *        launched from this AMI will have HttpTokens automatically set to required so that, by default, the instance
     * requires
     *        that IMDSv2 is used when requesting instance metadata. In addition, HttpPutResponseHopLimit is set to 2. For
     * more
     *        information, see Configure the AMI in the Amazon EC2 User Guide. If you set the value to v2.0, make sure that
     * your
     *        AMI software can support IMDSv2.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description A description for your AMI.
     * @param ?ArchitectureValues $architecture The architecture of the AMI. Default: For Amazon EBS-backed AMIs, i386. For
     *        instance store-backed AMIs, the architecture specified in the manifest file.
     * @param ?string $kernelId The ID of the kernel.
     * @param ?string $ramdiskId The ID of the RAM disk.
     * @param ?string $rootDeviceName The device name of the root device volume (for example, /dev/sda1).
     * @param list<\Aws\Services\Ec2\Shape\BlockDeviceMapping>|null $blockDeviceMappings
     * @param ?string $virtualizationType The type of virtualization (hvm | paravirtual). Default: paravirtual
     * @param ?string $sriovNetSupport Set to simple to enable enhanced networking with the Intel 82599 Virtual Function
     *        interface for the AMI and any instances that you launch from the AMI. There is no way to disable
     * sriovNetSupport at
     *        this time. This option is supported only for HVM AMIs. Specifying this option with a PV AMI can make instances
     *        launched from the AMI unreachable.
     * @param ?bool $enaSupport Set to true to enable enhanced networking with ENA for the AMI and any instances that you
     *        launch from the AMI. This option is supported only for HVM AMIs. Specifying this option with a PV AMI can make
     *        instances launched from the AMI unreachable.
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $imageLocation = null,
        public readonly ?array $billingProducts = null,
        BootModeValues|string|null $bootMode = null,
        TpmSupportValues|string|null $tpmSupport = null,
        /** @sensitive */
        public readonly ?string $uefiData = null,
        ImdsSupportValues|string|null $imdsSupport = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        ArchitectureValues|string|null $architecture = null,
        public readonly ?string $kernelId = null,
        public readonly ?string $ramdiskId = null,
        public readonly ?string $rootDeviceName = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?string $virtualizationType = null,
        public readonly ?string $sriovNetSupport = null,
        public readonly ?bool $enaSupport = null
    ) {
        $this->bootMode = $bootMode === null || $bootMode instanceof BootModeValues ? $bootMode : BootModeValues::fromValue($bootMode);
        $this->tpmSupport = $tpmSupport === null || $tpmSupport instanceof TpmSupportValues ? $tpmSupport : TpmSupportValues::fromValue($tpmSupport);
        $this->imdsSupport = $imdsSupport === null || $imdsSupport instanceof ImdsSupportValues ? $imdsSupport : ImdsSupportValues::fromValue($imdsSupport);
        $this->architecture = $architecture === null || $architecture instanceof ArchitectureValues ? $architecture : ArchitectureValues::fromValue($architecture);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::registerImageRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_IMAGE_LOCATION = $m[1];
        self::$SCHEMA_BILLING_PRODUCTS = $m[2];
        self::$SCHEMA_BOOT_MODE = $m[3];
        self::$SCHEMA_TPM_SUPPORT = $m[4];
        self::$SCHEMA_UEFI_DATA = $m[5];
        self::$SCHEMA_IMDS_SUPPORT = $m[6];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[7];
        self::$SCHEMA_DRY_RUN = $m[8];
        self::$SCHEMA_DESCRIPTION = $m[9];
        self::$SCHEMA_ARCHITECTURE = $m[10];
        self::$SCHEMA_KERNEL_ID = $m[11];
        self::$SCHEMA_RAMDISK_ID = $m[12];
        self::$SCHEMA_ROOT_DEVICE_NAME = $m[13];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[14];
        self::$SCHEMA_VIRTUALIZATION_TYPE = $m[15];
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
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 0);
        }
        if (isset($this->imageLocation)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_LOCATION, $this->imageLocation, 1);
        }
        if (isset($this->billingProducts)) {
            $serializer->serializeList(self::$SCHEMA_BILLING_PRODUCTS, $this->billingProducts, 2);
        }
        if (isset($this->bootMode)) {
            $serializer->serializeString(self::$SCHEMA_BOOT_MODE, $this->bootMode->value, 3);
        }
        if (isset($this->tpmSupport)) {
            $serializer->serializeString(self::$SCHEMA_TPM_SUPPORT, $this->tpmSupport->value, 4);
        }
        if (isset($this->uefiData)) {
            $serializer->serializeString(self::$SCHEMA_UEFI_DATA, $this->uefiData, 5);
        }
        if (isset($this->imdsSupport)) {
            $serializer->serializeString(self::$SCHEMA_IMDS_SUPPORT, $this->imdsSupport->value, 6);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 7);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 8);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 9);
        }
        if (isset($this->architecture)) {
            $serializer->serializeString(self::$SCHEMA_ARCHITECTURE, $this->architecture->value, 10);
        }
        if (isset($this->kernelId)) {
            $serializer->serializeString(self::$SCHEMA_KERNEL_ID, $this->kernelId, 11);
        }
        if (isset($this->ramdiskId)) {
            $serializer->serializeString(self::$SCHEMA_RAMDISK_ID, $this->ramdiskId, 12);
        }
        if (isset($this->rootDeviceName)) {
            $serializer->serializeString(self::$SCHEMA_ROOT_DEVICE_NAME, $this->rootDeviceName, 13);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 14);
        }
        if (isset($this->virtualizationType)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUALIZATION_TYPE, $this->virtualizationType, 15);
        }
        if (isset($this->sriovNetSupport)) {
            $serializer->serializeString(self::$SCHEMA_SRIOV_NET_SUPPORT, $this->sriovNetSupport, 16);
        }
        if (isset($this->enaSupport)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENA_SUPPORT, $this->enaSupport, 17);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->imageLocation,
            2 => $this->billingProducts,
            3 => $this->bootMode,
            4 => $this->tpmSupport,
            5 => $this->uefiData,
            6 => $this->imdsSupport,
            7 => $this->tagSpecifications,
            8 => $this->dryRun,
            9 => $this->description,
            10 => $this->architecture,
            11 => $this->kernelId,
            12 => $this->ramdiskId,
            13 => $this->rootDeviceName,
            14 => $this->blockDeviceMappings,
            15 => $this->virtualizationType,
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
            $this->name,
            $this->imageLocation,
            $this->billingProducts,
            $this->bootMode,
            $this->tpmSupport,
            $this->uefiData,
            $this->imdsSupport,
            $this->tagSpecifications,
            $this->dryRun,
            $this->description,
            $this->architecture,
            $this->kernelId,
            $this->ramdiskId,
            $this->rootDeviceName,
            $this->blockDeviceMappings,
            $this->virtualizationType,
            $this->sriovNetSupport,
            $this->enaSupport
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
