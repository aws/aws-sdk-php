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
 * Describes a disk image.
 */
final class DiskImageDescription implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DiskImageDescription';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CHECKSUM;
    private static Schema $SCHEMA_FORMAT;
    private static Schema $SCHEMA_IMPORT_MANIFEST_URL;
    private static Schema $SCHEMA_SIZE;

    public readonly ?DiskImageFormat $format;

    /**
     * @param ?string $checksum The checksum computed for the disk image.
     * @param ?DiskImageFormat $format The disk image format.
     * @param ?string $importManifestUrl A presigned URL for the import manifest stored in Amazon S3. For information about
     *        creating a presigned URL for an Amazon S3 object, read the "Query String Request Authentication Alternative"
     * section
     *        of the Authenticating REST Requests topic in the Amazon Simple Storage Service Developer Guide. For
     * information about
     *        the import manifest referenced by this API action, see VM Import Manifest.
     * @param ?int $size The size of the disk image, in GiB.
     */
    public function __construct(
        public readonly ?string $checksum = null,
        DiskImageFormat|string|null $format = null,
        /** @sensitive */
        public readonly ?string $importManifestUrl = null,
        public readonly ?int $size = null
    ) {
        $this->format = $format === null || $format instanceof DiskImageFormat ? $format : DiskImageFormat::fromValue($format);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::diskImageDescription();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CHECKSUM = $m[0];
        self::$SCHEMA_FORMAT = $m[1];
        self::$SCHEMA_IMPORT_MANIFEST_URL = $m[2];
        self::$SCHEMA_SIZE = $m[3];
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
        if (isset($this->checksum)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM, $this->checksum, 0);
        }
        if (isset($this->format)) {
            $serializer->serializeString(self::$SCHEMA_FORMAT, $this->format->value, 1);
        }
        if (isset($this->importManifestUrl)) {
            $serializer->serializeString(self::$SCHEMA_IMPORT_MANIFEST_URL, $this->importManifestUrl, 2);
        }
        if (isset($this->size)) {
            $serializer->serializeInteger(self::$SCHEMA_SIZE, $this->size, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->checksum,
            1 => $this->format,
            2 => $this->importManifestUrl,
            3 => $this->size,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->checksum,
            $this->format,
            $this->importManifestUrl,
            $this->size
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
