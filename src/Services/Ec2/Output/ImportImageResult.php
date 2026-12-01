<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ImportImageResult implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImportImageResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARCHITECTURE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_HYPERVISOR;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_IMPORT_TASK_ID;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_LICENSE_TYPE;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_SNAPSHOT_DETAILS;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_LICENSE_SPECIFICATIONS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_USAGE_OPERATION;

    /**
     * @param ?string $architecture The architecture of the virtual machine.
     * @param ?string $description A description of the import task.
     * @param ?bool $encrypted Indicates whether the AMI is encrypted.
     * @param ?string $hypervisor The target hypervisor of the import task.
     * @param ?string $imageId The ID of the Amazon Machine Image (AMI) created by the import task.
     * @param ?string $importTaskId The task ID of the import image task.
     * @param ?string $kmsKeyId The identifier for the symmetric KMS key that was used to create the encrypted AMI.
     * @param ?string $licenseType The license type of the virtual machine.
     * @param ?string $platform The operating system of the virtual machine.
     * @param ?string $progress The progress of the task.
     * @param list<\Aws\Services\Ec2\Shape\SnapshotDetail>|null $snapshotDetails
     * @param ?string $status A brief status of the task.
     * @param ?string $statusMessage A detailed status message of the import task.
     * @param list<\Aws\Services\Ec2\Shape\ImportImageLicenseConfigurationResponse>|null $licenseSpecifications
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $usageOperation The usage operation value.
     */
    public function __construct(
        public readonly ?string $architecture = null,
        public readonly ?string $description = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $hypervisor = null,
        public readonly ?string $imageId = null,
        public readonly ?string $importTaskId = null,
        public readonly ?string $kmsKeyId = null,
        public readonly ?string $licenseType = null,
        public readonly ?string $platform = null,
        public readonly ?string $progress = null,
        public readonly ?array $snapshotDetails = null,
        public readonly ?string $status = null,
        public readonly ?string $statusMessage = null,
        public readonly ?array $licenseSpecifications = null,
        public readonly ?array $tags = null,
        public readonly ?string $usageOperation = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::importImageResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARCHITECTURE = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_ENCRYPTED = $m[2];
        self::$SCHEMA_HYPERVISOR = $m[3];
        self::$SCHEMA_IMAGE_ID = $m[4];
        self::$SCHEMA_IMPORT_TASK_ID = $m[5];
        self::$SCHEMA_KMS_KEY_ID = $m[6];
        self::$SCHEMA_LICENSE_TYPE = $m[7];
        self::$SCHEMA_PLATFORM = $m[8];
        self::$SCHEMA_PROGRESS = $m[9];
        self::$SCHEMA_SNAPSHOT_DETAILS = $m[10];
        self::$SCHEMA_STATUS = $m[11];
        self::$SCHEMA_STATUS_MESSAGE = $m[12];
        self::$SCHEMA_LICENSE_SPECIFICATIONS = $m[13];
        self::$SCHEMA_TAGS = $m[14];
        self::$SCHEMA_USAGE_OPERATION = $m[15];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 2);
        }
        if (isset($this->hypervisor)) {
            $serializer->serializeString(self::$SCHEMA_HYPERVISOR, $this->hypervisor, 3);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 4);
        }
        if (isset($this->importTaskId)) {
            $serializer->serializeString(self::$SCHEMA_IMPORT_TASK_ID, $this->importTaskId, 5);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 6);
        }
        if (isset($this->licenseType)) {
            $serializer->serializeString(self::$SCHEMA_LICENSE_TYPE, $this->licenseType, 7);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform, 8);
        }
        if (isset($this->progress)) {
            $serializer->serializeString(self::$SCHEMA_PROGRESS, $this->progress, 9);
        }
        if (isset($this->snapshotDetails)) {
            $serializer->serializeList(self::$SCHEMA_SNAPSHOT_DETAILS, $this->snapshotDetails, 10);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status, 11);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 12);
        }
        if (isset($this->licenseSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_LICENSE_SPECIFICATIONS, $this->licenseSpecifications, 13);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 14);
        }
        if (isset($this->usageOperation)) {
            $serializer->serializeString(self::$SCHEMA_USAGE_OPERATION, $this->usageOperation, 15);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->architecture,
            1 => $this->description,
            2 => $this->encrypted,
            3 => $this->hypervisor,
            4 => $this->imageId,
            5 => $this->importTaskId,
            6 => $this->kmsKeyId,
            7 => $this->licenseType,
            8 => $this->platform,
            9 => $this->progress,
            10 => $this->snapshotDetails,
            11 => $this->status,
            12 => $this->statusMessage,
            13 => $this->licenseSpecifications,
            14 => $this->tags,
            15 => $this->usageOperation,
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
            $this->description,
            $this->encrypted,
            $this->hypervisor,
            $this->imageId,
            $this->importTaskId,
            $this->kmsKeyId,
            $this->licenseType,
            $this->platform,
            $this->progress,
            $this->snapshotDetails,
            $this->status,
            $this->statusMessage,
            $this->licenseSpecifications,
            $this->tags,
            $this->usageOperation
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
