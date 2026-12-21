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
 * Describes an image.
 */
final class Image implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Image';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PLATFORM_DETAILS;
    private static Schema $SCHEMA_USAGE_OPERATION;
    private static Schema $SCHEMA_BLOCK_DEVICE_MAPPINGS;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ENA_SUPPORT;
    private static Schema $SCHEMA_HYPERVISOR;
    private static Schema $SCHEMA_IMAGE_OWNER_ALIAS;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_ROOT_DEVICE_NAME;
    private static Schema $SCHEMA_ROOT_DEVICE_TYPE;
    private static Schema $SCHEMA_SRIOV_NET_SUPPORT;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VIRTUALIZATION_TYPE;
    private static Schema $SCHEMA_BOOT_MODE;
    private static Schema $SCHEMA_TPM_SUPPORT;
    private static Schema $SCHEMA_DEPRECATION_TIME;
    private static Schema $SCHEMA_IMDS_SUPPORT;
    private static Schema $SCHEMA_SOURCE_INSTANCE_ID;
    private static Schema $SCHEMA_DEREGISTRATION_PROTECTION;
    private static Schema $SCHEMA_LAST_LAUNCHED_TIME;
    private static Schema $SCHEMA_IMAGE_ALLOWED;
    private static Schema $SCHEMA_SOURCE_IMAGE_ID;
    private static Schema $SCHEMA_SOURCE_IMAGE_REGION;
    private static Schema $SCHEMA_FREE_TIER_ELIGIBLE;
    private static Schema $SCHEMA_PUBLIC_SSM_PARAMETER_NAME;
    private static Schema $SCHEMA_IMAGE_WATERMARKS;
    private static Schema $SCHEMA_SCAN_RESULTS;
    private static Schema $SCHEMA_INSTANCE_TYPE_SPECIFICATION;
    private static Schema $SCHEMA_OWNER_ORGANIZATION_PATHS;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_IMAGE_LOCATION;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_CREATION_DATE;
    private static Schema $SCHEMA_PUBLIC;
    private static Schema $SCHEMA_PRODUCT_CODES;
    private static Schema $SCHEMA_ARCHITECTURE;
    private static Schema $SCHEMA_IMAGE_TYPE;
    private static Schema $SCHEMA_KERNEL_ID;
    private static Schema $SCHEMA_RAMDISK_ID;
    private static Schema $SCHEMA_PLATFORM;

    public readonly ?HypervisorType $hypervisor;
    public readonly ?DeviceType $rootDeviceType;
    public readonly ?VirtualizationType $virtualizationType;
    public readonly ?BootModeValues $bootMode;
    public readonly ?TpmSupportValues $tpmSupport;
    public readonly ?ImdsSupportValues $imdsSupport;
    public readonly ?ImageState $state;
    public readonly ?ArchitectureValues $architecture;
    public readonly ?ImageTypeValues $imageType;
    public readonly ?PlatformValues $platform;

    /**
     * @param ?string $platformDetails The platform details associated with the billing code of the AMI. For more
     *        information, see Understand AMI billing information in the Amazon EC2 User Guide.
     * @param ?string $usageOperation The operation of the Amazon EC2 instance and the billing code that is associated with
     *        the AMI. usageOperation corresponds to the lineitem/Operation column on your Amazon Web Services Cost and
     * Usage
     *        Report and in the Amazon Web Services Price List API. You can view these fields on the Instances or AMIs pages
     * in the
     *        Amazon EC2 console, or in the responses that are returned by the DescribeImages command in the Amazon EC2 API,
     * or the
     *        describe-images command in the CLI.
     * @param list<\Aws\Services\Ec2\Shape\BlockDeviceMapping>|null $blockDeviceMappings
     * @param ?string $description The description of the AMI that was provided during image creation.
     * @param ?bool $enaSupport Specifies whether enhanced networking with ENA is enabled.
     * @param ?HypervisorType $hypervisor The hypervisor type of the image. Only xen is supported. ovm is not supported.
     * @param ?string $imageOwnerAlias The owner alias (amazon | aws-backup-vault | aws-marketplace).
     * @param ?string $name The name of the AMI that was provided during image creation.
     * @param ?string $rootDeviceName The device name of the root device volume (for example, /dev/sda1).
     * @param ?DeviceType $rootDeviceType The type of root device used by the AMI. The AMI can use an Amazon EBS volume or
     *        an instance store volume.
     * @param ?string $sriovNetSupport Specifies whether enhanced networking with the Intel 82599 Virtual Function interface
     *        is enabled.
     * @param ?StateReason $stateReason The reason for the state change.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?VirtualizationType $virtualizationType The type of virtualization of the AMI.
     * @param ?BootModeValues $bootMode The boot mode of the image. For more information, see Instance launch behavior with
     *        Amazon EC2 boot modes in the Amazon EC2 User Guide.
     * @param ?TpmSupportValues $tpmSupport If the image is configured for NitroTPM support, the value is v2.0. For more
     *        information, see NitroTPM in the Amazon EC2 User Guide.
     * @param ?string $deprecationTime The date and time to deprecate the AMI, in UTC, in the following format:
     *        YYYY-MM-DDTHH:MM:SSZ. If you specified a value for seconds, Amazon EC2 rounds the seconds to the nearest
     * minute.
     * @param ?ImdsSupportValues $imdsSupport If v2.0, it indicates that IMDSv2 is specified in the AMI. Instances launched
     *        from this AMI will have HttpTokens automatically set to required so that, by default, the instance requires
     * that
     *        IMDSv2 is used when requesting instance metadata. In addition, HttpPutResponseHopLimit is set to 2. For more
     *        information, see Configure the AMI in the Amazon EC2 User Guide.
     * @param ?string $sourceInstanceId The ID of the instance that the AMI was created from if the AMI was created using
     *        CreateImage. This field only appears if the AMI was created using CreateImage.
     * @param ?string $deregistrationProtection Indicates whether deregistration protection is enabled for the AMI.
     * @param ?string $lastLaunchedTime The date and time, in ISO 8601 date-time format, when the AMI was last used to
     *        launch an EC2 instance. When the AMI is used to launch an instance, there is a 24-hour delay before that usage
     * is
     *        reported. lastLaunchedTime data is available starting April 2017.
     * @param ?bool $imageAllowed If true, the AMI satisfies the criteria for Allowed AMIs and can be discovered and used in
     *        the account. If false and Allowed AMIs is set to enabled, the AMI can't be discovered or used in the account.
     * If
     *        false and Allowed AMIs is set to audit-mode, the AMI can be discovered and used in the account. For more
     * information,
     *        see Control the discovery and use of AMIs in Amazon EC2 with Allowed AMIs in Amazon EC2 User Guide.
     * @param ?string $sourceImageId The ID of the source AMI from which the AMI was created.
     * @param ?string $sourceImageRegion The Region of the source AMI.
     * @param ?bool $freeTierEligible Indicates whether the image is eligible for Amazon Web Services Free Tier. If true,
     *        the AMI is eligible for Free Tier and can be used to launch instances under the Free Tier limits. If false,
     * the AMI
     *        is not eligible for Free Tier.
     * @param ?string $publicSsmParameterName The name of the public Systems Manager parameter that resolves to this AMI,
     *        under the aws/service/ namespace.
     * @param list<\Aws\Services\Ec2\Shape\ImageWatermark>|null $imageWatermarks
     * @param ?ScanResults $scanResults The Amazon Inspector scan results for the AMI. This information is present only for
     *        AMIs that Amazon Inspector has scanned. When you share an AMI with other accounts, organizations, or
     * organizational
     *        units (OUs), or make it public, its scan results are available to the accounts that can use the AMI.
     * @param ?InstanceTypeSpecification $instanceTypeSpecification The instance type specification for the AMI, which
     *        defines which instance types are compatible with this image.
     * @param list<\Aws\Services\Ec2\Shape\OwnerOrganizationPath>|null $ownerOrganizationPaths
     * @param ?string $imageId The ID of the AMI.
     * @param ?string $imageLocation The location of the AMI.
     * @param ?ImageState $state The current state of the AMI. If the state is available, the image is successfully
     *        registered and can be used to launch an instance.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the image.
     * @param ?string $creationDate The date and time the image was created.
     * @param ?bool $public Indicates whether the image has public launch permissions. The value is true if this image has
     *        public launch permissions or false if it has only implicit and explicit launch permissions.
     * @param list<\Aws\Services\Ec2\Shape\ProductCode>|null $productCodes
     * @param ?ArchitectureValues $architecture The architecture of the image.
     * @param ?ImageTypeValues $imageType The type of image.
     * @param ?string $kernelId The kernel associated with the image, if any. Only applicable for machine images.
     * @param ?string $ramdiskId The RAM disk associated with the image, if any. Only applicable for machine images.
     * @param ?PlatformValues $platform This value is set to windows for Windows AMIs; otherwise, it is blank.
     */
    public function __construct(
        public readonly ?string $platformDetails = null,
        public readonly ?string $usageOperation = null,
        public readonly ?array $blockDeviceMappings = null,
        public readonly ?string $description = null,
        public readonly ?bool $enaSupport = null,
        HypervisorType|string|null $hypervisor = null,
        public readonly ?string $imageOwnerAlias = null,
        public readonly ?string $name = null,
        public readonly ?string $rootDeviceName = null,
        DeviceType|string|null $rootDeviceType = null,
        public readonly ?string $sriovNetSupport = null,
        public readonly ?StateReason $stateReason = null,
        public readonly ?array $tags = null,
        VirtualizationType|string|null $virtualizationType = null,
        BootModeValues|string|null $bootMode = null,
        TpmSupportValues|string|null $tpmSupport = null,
        public readonly ?string $deprecationTime = null,
        ImdsSupportValues|string|null $imdsSupport = null,
        public readonly ?string $sourceInstanceId = null,
        public readonly ?string $deregistrationProtection = null,
        public readonly ?string $lastLaunchedTime = null,
        public readonly ?bool $imageAllowed = null,
        public readonly ?string $sourceImageId = null,
        public readonly ?string $sourceImageRegion = null,
        public readonly ?bool $freeTierEligible = null,
        public readonly ?string $publicSsmParameterName = null,
        public readonly ?array $imageWatermarks = null,
        public readonly ?ScanResults $scanResults = null,
        public readonly ?InstanceTypeSpecification $instanceTypeSpecification = null,
        public readonly ?array $ownerOrganizationPaths = null,
        public readonly ?string $imageId = null,
        public readonly ?string $imageLocation = null,
        ImageState|string|null $state = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $creationDate = null,
        public readonly ?bool $public = null,
        public readonly ?array $productCodes = null,
        ArchitectureValues|string|null $architecture = null,
        ImageTypeValues|string|null $imageType = null,
        public readonly ?string $kernelId = null,
        public readonly ?string $ramdiskId = null,
        PlatformValues|string|null $platform = null
    ) {
        $this->hypervisor = $hypervisor === null || $hypervisor instanceof HypervisorType ? $hypervisor : HypervisorType::fromValue($hypervisor);
        $this->rootDeviceType = $rootDeviceType === null || $rootDeviceType instanceof DeviceType ? $rootDeviceType : DeviceType::fromValue($rootDeviceType);
        $this->virtualizationType = $virtualizationType === null || $virtualizationType instanceof VirtualizationType ? $virtualizationType : VirtualizationType::fromValue($virtualizationType);
        $this->bootMode = $bootMode === null || $bootMode instanceof BootModeValues ? $bootMode : BootModeValues::fromValue($bootMode);
        $this->tpmSupport = $tpmSupport === null || $tpmSupport instanceof TpmSupportValues ? $tpmSupport : TpmSupportValues::fromValue($tpmSupport);
        $this->imdsSupport = $imdsSupport === null || $imdsSupport instanceof ImdsSupportValues ? $imdsSupport : ImdsSupportValues::fromValue($imdsSupport);
        $this->state = $state === null || $state instanceof ImageState ? $state : ImageState::fromValue($state);
        $this->architecture = $architecture === null || $architecture instanceof ArchitectureValues ? $architecture : ArchitectureValues::fromValue($architecture);
        $this->imageType = $imageType === null || $imageType instanceof ImageTypeValues ? $imageType : ImageTypeValues::fromValue($imageType);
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
        $s = Schemas::image();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PLATFORM_DETAILS = $m[0];
        self::$SCHEMA_USAGE_OPERATION = $m[1];
        self::$SCHEMA_BLOCK_DEVICE_MAPPINGS = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_ENA_SUPPORT = $m[4];
        self::$SCHEMA_HYPERVISOR = $m[5];
        self::$SCHEMA_IMAGE_OWNER_ALIAS = $m[6];
        self::$SCHEMA_NAME = $m[7];
        self::$SCHEMA_ROOT_DEVICE_NAME = $m[8];
        self::$SCHEMA_ROOT_DEVICE_TYPE = $m[9];
        self::$SCHEMA_SRIOV_NET_SUPPORT = $m[10];
        self::$SCHEMA_STATE_REASON = $m[11];
        self::$SCHEMA_TAGS = $m[12];
        self::$SCHEMA_VIRTUALIZATION_TYPE = $m[13];
        self::$SCHEMA_BOOT_MODE = $m[14];
        self::$SCHEMA_TPM_SUPPORT = $m[15];
        self::$SCHEMA_DEPRECATION_TIME = $m[16];
        self::$SCHEMA_IMDS_SUPPORT = $m[17];
        self::$SCHEMA_SOURCE_INSTANCE_ID = $m[18];
        self::$SCHEMA_DEREGISTRATION_PROTECTION = $m[19];
        self::$SCHEMA_LAST_LAUNCHED_TIME = $m[20];
        self::$SCHEMA_IMAGE_ALLOWED = $m[21];
        self::$SCHEMA_SOURCE_IMAGE_ID = $m[22];
        self::$SCHEMA_SOURCE_IMAGE_REGION = $m[23];
        self::$SCHEMA_FREE_TIER_ELIGIBLE = $m[24];
        self::$SCHEMA_PUBLIC_SSM_PARAMETER_NAME = $m[25];
        self::$SCHEMA_IMAGE_WATERMARKS = $m[26];
        self::$SCHEMA_SCAN_RESULTS = $m[27];
        self::$SCHEMA_INSTANCE_TYPE_SPECIFICATION = $m[28];
        self::$SCHEMA_OWNER_ORGANIZATION_PATHS = $m[29];
        self::$SCHEMA_IMAGE_ID = $m[30];
        self::$SCHEMA_IMAGE_LOCATION = $m[31];
        self::$SCHEMA_STATE = $m[32];
        self::$SCHEMA_OWNER_ID = $m[33];
        self::$SCHEMA_CREATION_DATE = $m[34];
        self::$SCHEMA_PUBLIC = $m[35];
        self::$SCHEMA_PRODUCT_CODES = $m[36];
        self::$SCHEMA_ARCHITECTURE = $m[37];
        self::$SCHEMA_IMAGE_TYPE = $m[38];
        self::$SCHEMA_KERNEL_ID = $m[39];
        self::$SCHEMA_RAMDISK_ID = $m[40];
        self::$SCHEMA_PLATFORM = $m[41];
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
        if (isset($this->platformDetails)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM_DETAILS, $this->platformDetails, 0);
        }
        if (isset($this->usageOperation)) {
            $serializer->serializeString(self::$SCHEMA_USAGE_OPERATION, $this->usageOperation, 1);
        }
        if (isset($this->blockDeviceMappings)) {
            $serializer->serializeList(self::$SCHEMA_BLOCK_DEVICE_MAPPINGS, $this->blockDeviceMappings, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->enaSupport)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENA_SUPPORT, $this->enaSupport, 4);
        }
        if (isset($this->hypervisor)) {
            $serializer->serializeString(self::$SCHEMA_HYPERVISOR, $this->hypervisor->value, 5);
        }
        if (isset($this->imageOwnerAlias)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_OWNER_ALIAS, $this->imageOwnerAlias, 6);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 7);
        }
        if (isset($this->rootDeviceName)) {
            $serializer->serializeString(self::$SCHEMA_ROOT_DEVICE_NAME, $this->rootDeviceName, 8);
        }
        if (isset($this->rootDeviceType)) {
            $serializer->serializeString(self::$SCHEMA_ROOT_DEVICE_TYPE, $this->rootDeviceType->value, 9);
        }
        if (isset($this->sriovNetSupport)) {
            $serializer->serializeString(self::$SCHEMA_SRIOV_NET_SUPPORT, $this->sriovNetSupport, 10);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeStruct(self::$SCHEMA_STATE_REASON, $this->stateReason, 11);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 12);
        }
        if (isset($this->virtualizationType)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUALIZATION_TYPE, $this->virtualizationType->value, 13);
        }
        if (isset($this->bootMode)) {
            $serializer->serializeString(self::$SCHEMA_BOOT_MODE, $this->bootMode->value, 14);
        }
        if (isset($this->tpmSupport)) {
            $serializer->serializeString(self::$SCHEMA_TPM_SUPPORT, $this->tpmSupport->value, 15);
        }
        if (isset($this->deprecationTime)) {
            $serializer->serializeString(self::$SCHEMA_DEPRECATION_TIME, $this->deprecationTime, 16);
        }
        if (isset($this->imdsSupport)) {
            $serializer->serializeString(self::$SCHEMA_IMDS_SUPPORT, $this->imdsSupport->value, 17);
        }
        if (isset($this->sourceInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_INSTANCE_ID, $this->sourceInstanceId, 18);
        }
        if (isset($this->deregistrationProtection)) {
            $serializer->serializeString(self::$SCHEMA_DEREGISTRATION_PROTECTION, $this->deregistrationProtection, 19);
        }
        if (isset($this->lastLaunchedTime)) {
            $serializer->serializeString(self::$SCHEMA_LAST_LAUNCHED_TIME, $this->lastLaunchedTime, 20);
        }
        if (isset($this->imageAllowed)) {
            $serializer->serializeBoolean(self::$SCHEMA_IMAGE_ALLOWED, $this->imageAllowed, 21);
        }
        if (isset($this->sourceImageId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IMAGE_ID, $this->sourceImageId, 22);
        }
        if (isset($this->sourceImageRegion)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IMAGE_REGION, $this->sourceImageRegion, 23);
        }
        if (isset($this->freeTierEligible)) {
            $serializer->serializeBoolean(self::$SCHEMA_FREE_TIER_ELIGIBLE, $this->freeTierEligible, 24);
        }
        if (isset($this->publicSsmParameterName)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_SSM_PARAMETER_NAME, $this->publicSsmParameterName, 25);
        }
        if (isset($this->imageWatermarks)) {
            $serializer->serializeList(self::$SCHEMA_IMAGE_WATERMARKS, $this->imageWatermarks, 26);
        }
        if (isset($this->scanResults)) {
            $serializer->serializeStruct(self::$SCHEMA_SCAN_RESULTS, $this->scanResults, 27);
        }
        if (isset($this->instanceTypeSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_TYPE_SPECIFICATION, $this->instanceTypeSpecification, 28);
        }
        if (isset($this->ownerOrganizationPaths)) {
            $serializer->serializeList(self::$SCHEMA_OWNER_ORGANIZATION_PATHS, $this->ownerOrganizationPaths, 29);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 30);
        }
        if (isset($this->imageLocation)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_LOCATION, $this->imageLocation, 31);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 32);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 33);
        }
        if (isset($this->creationDate)) {
            $serializer->serializeString(self::$SCHEMA_CREATION_DATE, $this->creationDate, 34);
        }
        if (isset($this->public)) {
            $serializer->serializeBoolean(self::$SCHEMA_PUBLIC, $this->public, 35);
        }
        if (isset($this->productCodes)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_CODES, $this->productCodes, 36);
        }
        if (isset($this->architecture)) {
            $serializer->serializeString(self::$SCHEMA_ARCHITECTURE, $this->architecture->value, 37);
        }
        if (isset($this->imageType)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_TYPE, $this->imageType->value, 38);
        }
        if (isset($this->kernelId)) {
            $serializer->serializeString(self::$SCHEMA_KERNEL_ID, $this->kernelId, 39);
        }
        if (isset($this->ramdiskId)) {
            $serializer->serializeString(self::$SCHEMA_RAMDISK_ID, $this->ramdiskId, 40);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform->value, 41);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->platformDetails,
            1 => $this->usageOperation,
            2 => $this->blockDeviceMappings,
            3 => $this->description,
            4 => $this->enaSupport,
            5 => $this->hypervisor,
            6 => $this->imageOwnerAlias,
            7 => $this->name,
            8 => $this->rootDeviceName,
            9 => $this->rootDeviceType,
            10 => $this->sriovNetSupport,
            11 => $this->stateReason,
            12 => $this->tags,
            13 => $this->virtualizationType,
            14 => $this->bootMode,
            15 => $this->tpmSupport,
            16 => $this->deprecationTime,
            17 => $this->imdsSupport,
            18 => $this->sourceInstanceId,
            19 => $this->deregistrationProtection,
            20 => $this->lastLaunchedTime,
            21 => $this->imageAllowed,
            22 => $this->sourceImageId,
            23 => $this->sourceImageRegion,
            24 => $this->freeTierEligible,
            25 => $this->publicSsmParameterName,
            26 => $this->imageWatermarks,
            27 => $this->scanResults,
            28 => $this->instanceTypeSpecification,
            29 => $this->ownerOrganizationPaths,
            30 => $this->imageId,
            31 => $this->imageLocation,
            32 => $this->state,
            33 => $this->ownerId,
            34 => $this->creationDate,
            35 => $this->public,
            36 => $this->productCodes,
            37 => $this->architecture,
            38 => $this->imageType,
            39 => $this->kernelId,
            40 => $this->ramdiskId,
            41 => $this->platform,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->platformDetails,
            $this->usageOperation,
            $this->blockDeviceMappings,
            $this->description,
            $this->enaSupport,
            $this->hypervisor,
            $this->imageOwnerAlias,
            $this->name,
            $this->rootDeviceName,
            $this->rootDeviceType,
            $this->sriovNetSupport,
            $this->stateReason,
            $this->tags,
            $this->virtualizationType,
            $this->bootMode,
            $this->tpmSupport,
            $this->deprecationTime,
            $this->imdsSupport,
            $this->sourceInstanceId,
            $this->deregistrationProtection,
            $this->lastLaunchedTime,
            $this->imageAllowed,
            $this->sourceImageId,
            $this->sourceImageRegion,
            $this->freeTierEligible,
            $this->publicSsmParameterName,
            $this->imageWatermarks,
            $this->scanResults,
            $this->instanceTypeSpecification,
            $this->ownerOrganizationPaths,
            $this->imageId,
            $this->imageLocation,
            $this->state,
            $this->ownerId,
            $this->creationDate,
            $this->public,
            $this->productCodes,
            $this->architecture,
            $this->imageType,
            $this->kernelId,
            $this->ramdiskId,
            $this->platform
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
