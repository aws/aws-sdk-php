<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\DiskImageFormat;
use Aws\Services\Ec2\Shape\ExportTaskS3LocationRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ExportImageRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ExportImageRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DISK_IMAGE_FORMAT;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_S3_EXPORT_LOCATION;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ROLE_NAME;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?DiskImageFormat $diskImageFormat;

    /**
     * @param ?DiskImageFormat $diskImageFormat The disk image format.
     * @param ?string $imageId The ID of the image.
     * @param ?ExportTaskS3LocationRequest $s3ExportLocation The Amazon S3 bucket for the destination image. The destination
     *        bucket must exist.
     * @param ?string $clientToken Token to enable idempotency for export image requests.
     * @param ?string $description A description of the image being exported. The maximum length is 255 characters.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $roleName The name of the role that grants VM Import/Export permission to export images to your Amazon
     *        S3 bucket. If this parameter is not specified, the default role is named 'vmimport'.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        DiskImageFormat|string|null $diskImageFormat = null,
        public readonly ?string $imageId = null,
        public readonly ?ExportTaskS3LocationRequest $s3ExportLocation = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $description = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $roleName = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->diskImageFormat = $diskImageFormat === null || $diskImageFormat instanceof DiskImageFormat ? $diskImageFormat : DiskImageFormat::fromValue($diskImageFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportImageRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DISK_IMAGE_FORMAT = $m[0];
        self::$SCHEMA_IMAGE_ID = $m[1];
        self::$SCHEMA_S3_EXPORT_LOCATION = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_ROLE_NAME = $m[6];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[7];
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
        if (isset($this->diskImageFormat)) {
            $serializer->serializeString(self::$SCHEMA_DISK_IMAGE_FORMAT, $this->diskImageFormat->value, 0);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 1);
        }
        if (isset($this->s3ExportLocation)) {
            $serializer->serializeStruct(self::$SCHEMA_S3_EXPORT_LOCATION, $this->s3ExportLocation, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->roleName)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_NAME, $this->roleName, 6);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->diskImageFormat,
            1 => $this->imageId,
            2 => $this->s3ExportLocation,
            3 => $this->clientToken,
            4 => $this->description,
            5 => $this->dryRun,
            6 => $this->roleName,
            7 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->diskImageFormat,
            $this->imageId,
            $this->s3ExportLocation,
            $this->clientToken,
            $this->description,
            $this->dryRun,
            $this->roleName,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
