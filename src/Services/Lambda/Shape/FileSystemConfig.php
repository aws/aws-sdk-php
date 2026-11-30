<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Details about the connection between a Lambda function and an Amazon EFS file system or an Amazon S3 file system.
 */
final class FileSystemConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#FileSystemConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_LOCAL_MOUNT_PATH;
    private static Schema $SCHEMA_S3_FILES_CONFIG;

    /**
     * @param ?string $arn The Amazon Resource Name (ARN) of the Amazon EFS or Amazon S3 Files access point that provides
     *        access to the file system.
     * @param ?string $localMountPath The path where the function can access the file system, starting with /mnt/.
     * @param ?S3FilesConfig $s3FilesConfig The configuration for how your function accesses data on an Amazon S3 file
     *        system. Valid only when the file system access point ARN is an Amazon S3 Files access point. If you specify a
     *        different access point type (for example, Amazon Elastic File System), the operation returns an
     *        InvalidParameterException.
     */
    public function __construct(
        public readonly ?string $arn = null,
        public readonly ?string $localMountPath = null,
        public readonly ?S3FilesConfig $s3FilesConfig = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fileSystemConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARN = $m[0];
        self::$SCHEMA_LOCAL_MOUNT_PATH = $m[1];
        self::$SCHEMA_S3_FILES_CONFIG = $m[2];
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
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 0);
        }
        if (isset($this->localMountPath)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_MOUNT_PATH, $this->localMountPath, 1);
        }
        if (isset($this->s3FilesConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_S3_FILES_CONFIG, $this->s3FilesConfig, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->arn,
            1 => $this->localMountPath,
            2 => $this->s3FilesConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->arn,
            $this->localMountPath,
            $this->s3FilesConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
