<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\BootModeValues;
use Aws\Services\Ec2\Shape\ClientData;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ImportImageRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImportImageRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARCHITECTURE;
    private static Schema $SCHEMA_CLIENT_DATA;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DISK_CONTAINERS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_HYPERVISOR;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_LICENSE_TYPE;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_ROLE_NAME;
    private static Schema $SCHEMA_LICENSE_SPECIFICATIONS;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_USAGE_OPERATION;
    private static Schema $SCHEMA_BOOT_MODE;

    public readonly ?BootModeValues $bootMode;

    /**
     * @param ?string $architecture The architecture of the virtual machine. Valid values: i386 | x86_64
     * @param ?ClientData $clientData The client-specific data.
     * @param ?string $clientToken The token to enable idempotency for VM import requests.
     * @param ?string $description A description string for the import image task.
     * @param list<\Aws\Services\Ec2\Shape\ImageDiskContainer>|null $diskContainers
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $encrypted Specifies whether the destination AMI of the imported image should be encrypted. The default
     *        KMS key for EBS is used unless you specify a non-default KMS key using KmsKeyId. For more information, see
     * Amazon EBS
     *        Encryption in the Amazon Elastic Compute Cloud User Guide.
     * @param ?string $hypervisor The target hypervisor platform. Valid values: xen
     * @param ?string $kmsKeyId An identifier for the symmetric KMS key to use when creating the encrypted AMI. This
     *        parameter is only required if you want to use a non-default KMS key; if this parameter is not specified, the
     * default
     *        KMS key for EBS is used. If a KmsKeyId is specified, the Encrypted flag must also be set. The KMS key
     * identifier may
     *        be provided in any of the following formats: Key ID Key alias ARN using key ID. The ID ARN contains the
     * arn:aws:kms
     *        namespace, followed by the Region of the key, the Amazon Web Services account ID of the key owner, the key
     * namespace,
     *        and then the key ID. For example, arn:aws:kms:us-east-1:012345678910:key/abcd1234-a123-456a-a12b-a123b4cd56ef.
     * ARN
     *        using key alias. The alias ARN contains the arn:aws:kms namespace, followed by the Region of the key, the
     * Amazon Web
     *        Services account ID of the key owner, the alias namespace, and then the key alias. For example,
     *        arn:aws:kms:us-east-1:012345678910:alias/ExampleAlias. Amazon Web Services parses KmsKeyId asynchronously,
     * meaning
     *        that the action you call may appear to complete even though you provided an invalid identifier. This action
     * will
     *        eventually report failure. The specified KMS key must exist in the Region that the AMI is being copied to.
     * Amazon EBS
     *        does not support asymmetric KMS keys.
     * @param ?string $licenseType The license type to be used for the Amazon Machine Image (AMI) after importing. Specify
     *        AWS to replace the source-system license with an Amazon Web Services license or BYOL to retain the
     * source-system
     *        license. Leaving this parameter undefined is the same as choosing AWS when importing a Windows Server
     * operating
     *        system, and the same as choosing BYOL when importing a Windows client operating system (such as Windows 10) or
     * a
     *        Linux operating system. To use BYOL, you must have existing licenses with rights to use these licenses in a
     * third
     *        party cloud, such as Amazon Web Services. For more information, see Prerequisites in the VM Import/Export User
     * Guide.
     * @param ?string $platform The operating system of the virtual machine. If you import a VM that is compatible with
     *        Unified Extensible Firmware Interface (UEFI) using an EBS snapshot, you must specify a value for the platform.
     * Valid
     *        values: Windows | Linux
     * @param ?string $roleName The name of the role to use when not using the default role, 'vmimport'.
     * @param list<\Aws\Services\Ec2\Shape\ImportImageLicenseConfigurationRequest>|null $licenseSpecifications
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $usageOperation The usage operation value. For more information, see Licensing options in the VM
     *        Import/Export User Guide.
     * @param ?BootModeValues $bootMode The boot mode of the virtual machine. The uefi-preferred boot mode isn't supported
     *        for importing images. For more information, see Boot modes in the VM Import/Export User Guide.
     */
    public function __construct(
        public readonly ?string $architecture = null,
        public readonly ?ClientData $clientData = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $description = null,
        public readonly ?array $diskContainers = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $hypervisor = null,
        public readonly ?string $kmsKeyId = null,
        public readonly ?string $licenseType = null,
        public readonly ?string $platform = null,
        public readonly ?string $roleName = null,
        public readonly ?array $licenseSpecifications = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $usageOperation = null,
        BootModeValues|string|null $bootMode = null
    ) {
        $this->bootMode = $bootMode === null || $bootMode instanceof BootModeValues ? $bootMode : BootModeValues::fromValue($bootMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::importImageRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARCHITECTURE = $m[0];
        self::$SCHEMA_CLIENT_DATA = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_DISK_CONTAINERS = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_ENCRYPTED = $m[6];
        self::$SCHEMA_HYPERVISOR = $m[7];
        self::$SCHEMA_KMS_KEY_ID = $m[8];
        self::$SCHEMA_LICENSE_TYPE = $m[9];
        self::$SCHEMA_PLATFORM = $m[10];
        self::$SCHEMA_ROLE_NAME = $m[11];
        self::$SCHEMA_LICENSE_SPECIFICATIONS = $m[12];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[13];
        self::$SCHEMA_USAGE_OPERATION = $m[14];
        self::$SCHEMA_BOOT_MODE = $m[15];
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
            $serializer->serializeString(self::$SCHEMA_ARCHITECTURE, $this->architecture, 0);
        }
        if (isset($this->clientData)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_DATA, $this->clientData, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->diskContainers)) {
            $serializer->serializeList(self::$SCHEMA_DISK_CONTAINERS, $this->diskContainers, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 6);
        }
        if (isset($this->hypervisor)) {
            $serializer->serializeString(self::$SCHEMA_HYPERVISOR, $this->hypervisor, 7);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 8);
        }
        if (isset($this->licenseType)) {
            $serializer->serializeString(self::$SCHEMA_LICENSE_TYPE, $this->licenseType, 9);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform, 10);
        }
        if (isset($this->roleName)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_NAME, $this->roleName, 11);
        }
        if (isset($this->licenseSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_LICENSE_SPECIFICATIONS, $this->licenseSpecifications, 12);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 13);
        }
        if (isset($this->usageOperation)) {
            $serializer->serializeString(self::$SCHEMA_USAGE_OPERATION, $this->usageOperation, 14);
        }
        if (isset($this->bootMode)) {
            $serializer->serializeString(self::$SCHEMA_BOOT_MODE, $this->bootMode->value, 15);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->architecture,
            1 => $this->clientData,
            2 => $this->clientToken,
            3 => $this->description,
            4 => $this->diskContainers,
            5 => $this->dryRun,
            6 => $this->encrypted,
            7 => $this->hypervisor,
            8 => $this->kmsKeyId,
            9 => $this->licenseType,
            10 => $this->platform,
            11 => $this->roleName,
            12 => $this->licenseSpecifications,
            13 => $this->tagSpecifications,
            14 => $this->usageOperation,
            15 => $this->bootMode,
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
            $this->clientData,
            $this->clientToken,
            $this->description,
            $this->diskContainers,
            $this->dryRun,
            $this->encrypted,
            $this->hypervisor,
            $this->kmsKeyId,
            $this->licenseType,
            $this->platform,
            $this->roleName,
            $this->licenseSpecifications,
            $this->tagSpecifications,
            $this->usageOperation,
            $this->bootMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
