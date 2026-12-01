<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\OutputFormat;
use Aws\Services\Ec2\Shape\Schedule;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateCapacityManagerDataExportRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateCapacityManagerDataExportRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_S3_BUCKET_NAME;
    private static Schema $SCHEMA_SCHEDULE;
    private static Schema $SCHEMA_OUTPUT_FORMAT;
    private static Schema $SCHEMA_S3_BUCKET_PREFIX;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?Schedule $schedule;
    public readonly ?OutputFormat $outputFormat;

    /**
     * @param ?string $s3BucketName The name of the S3 bucket where the capacity data export files will be delivered. The
     *        bucket must exist and you must have write permissions to it.
     * @param ?Schedule $schedule The frequency at which data exports are generated.
     * @param ?OutputFormat $outputFormat The file format for the exported data. Parquet format is recommended for large
     *        datasets and better compression.
     * @param ?string $s3BucketPrefix The S3 key prefix for the exported data files. This allows you to organize exports in
     *        a specific folder structure within your bucket. If not specified, files are placed at the bucket root.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $s3BucketName = null,
        Schedule|string|null $schedule = null,
        OutputFormat|string|null $outputFormat = null,
        public readonly ?string $s3BucketPrefix = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->schedule = $schedule === null || $schedule instanceof Schedule ? $schedule : Schedule::fromValue($schedule);
        $this->outputFormat = $outputFormat === null || $outputFormat instanceof OutputFormat ? $outputFormat : OutputFormat::fromValue($outputFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createCapacityManagerDataExportRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_S3_BUCKET_NAME = $m[0];
        self::$SCHEMA_SCHEDULE = $m[1];
        self::$SCHEMA_OUTPUT_FORMAT = $m[2];
        self::$SCHEMA_S3_BUCKET_PREFIX = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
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
        if (isset($this->s3BucketName)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET_NAME, $this->s3BucketName, 0);
        }
        if (isset($this->schedule)) {
            $serializer->serializeString(self::$SCHEMA_SCHEDULE, $this->schedule->value, 1);
        }
        if (isset($this->outputFormat)) {
            $serializer->serializeString(self::$SCHEMA_OUTPUT_FORMAT, $this->outputFormat->value, 2);
        }
        if (isset($this->s3BucketPrefix)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET_PREFIX, $this->s3BucketPrefix, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->s3BucketName,
            1 => $this->schedule,
            2 => $this->outputFormat,
            3 => $this->s3BucketPrefix,
            4 => $this->clientToken,
            5 => $this->dryRun,
            6 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->s3BucketName,
            $this->schedule,
            $this->outputFormat,
            $this->s3BucketPrefix,
            $this->clientToken,
            $this->dryRun,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
