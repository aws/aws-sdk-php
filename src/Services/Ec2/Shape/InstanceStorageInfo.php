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
 * Describes the instance store features that are supported by the instance type.
 */
final class InstanceStorageInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceStorageInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOTAL_SIZE_IN_GB;
    private static Schema $SCHEMA_DISKS;
    private static Schema $SCHEMA_NVME_SUPPORT;
    private static Schema $SCHEMA_ENCRYPTION_SUPPORT;

    public readonly ?EphemeralNvmeSupport $nvmeSupport;
    public readonly ?InstanceStorageEncryptionSupport $encryptionSupport;

    /**
     * @param ?int $totalSizeInGB The total size of the disks, in GB.
     * @param list<\Aws\Services\Ec2\Shape\DiskInfo>|null $disks
     * @param ?EphemeralNvmeSupport $nvmeSupport Indicates whether non-volatile memory express (NVMe) is supported.
     * @param ?InstanceStorageEncryptionSupport $encryptionSupport Indicates whether data is encrypted at rest.
     */
    public function __construct(
        public readonly ?int $totalSizeInGB = null,
        public readonly ?array $disks = null,
        EphemeralNvmeSupport|string|null $nvmeSupport = null,
        InstanceStorageEncryptionSupport|string|null $encryptionSupport = null
    ) {
        $this->nvmeSupport = $nvmeSupport === null || $nvmeSupport instanceof EphemeralNvmeSupport ? $nvmeSupport : EphemeralNvmeSupport::fromValue($nvmeSupport);
        $this->encryptionSupport = $encryptionSupport === null || $encryptionSupport instanceof InstanceStorageEncryptionSupport ? $encryptionSupport : InstanceStorageEncryptionSupport::fromValue($encryptionSupport);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceStorageInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOTAL_SIZE_IN_GB = $m[0];
        self::$SCHEMA_DISKS = $m[1];
        self::$SCHEMA_NVME_SUPPORT = $m[2];
        self::$SCHEMA_ENCRYPTION_SUPPORT = $m[3];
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
        if (isset($this->totalSizeInGB)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_SIZE_IN_GB, $this->totalSizeInGB, 0);
        }
        if (isset($this->disks)) {
            $serializer->serializeList(self::$SCHEMA_DISKS, $this->disks, 1);
        }
        if (isset($this->nvmeSupport)) {
            $serializer->serializeString(self::$SCHEMA_NVME_SUPPORT, $this->nvmeSupport->value, 2);
        }
        if (isset($this->encryptionSupport)) {
            $serializer->serializeString(self::$SCHEMA_ENCRYPTION_SUPPORT, $this->encryptionSupport->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->totalSizeInGB,
            1 => $this->disks,
            2 => $this->nvmeSupport,
            3 => $this->encryptionSupport,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->totalSizeInGB,
            $this->disks,
            $this->nvmeSupport,
            $this->encryptionSupport
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
