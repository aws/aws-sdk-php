<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains details about the destination of the export job. When you create an export job, specify only
 * DataFormat. SES writes the export file to a location that it manages. After the job completes, call GetExportJob and
 * use the S3Url that's returned to download the file. To store a copy in your own Amazon S3 bucket, upload the
 * downloaded file to your bucket. Do not include S3Url in the CreateExportJob request.
 */
final class ExportDestination implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ExportDestination';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DATA_FORMAT;
    private static Schema $SCHEMA_S3_URL;

    public readonly ?DataFormat $dataFormat;

    /**
     * @param ?DataFormat $dataFormat The data format of the final export job file, can be one of the following: CSV - A
     *        comma-separated values file. JSON - A Json file.
     * @param ?string $s3Url An Amazon S3 pre-signed URL that points to the generated export file. SES sets this value. It's
     *        returned only in the GetExportJob response, after the export job status is COMPLETED. The URL expires five
     * minutes
     *        after GetExportJob returns it. Call GetExportJob again to get a new URL. If you include this field in a
     *        CreateExportJob request, the request fails with a BadRequestException.
     */
    public function __construct(
        DataFormat|string|null $dataFormat = null,
        public readonly ?string $s3Url = null
    ) {
        $this->dataFormat = $dataFormat === null || $dataFormat instanceof DataFormat ? $dataFormat : DataFormat::fromValue($dataFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportDestination();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DATA_FORMAT = $m[0];
        self::$SCHEMA_S3_URL = $m[1];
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
        if (isset($this->dataFormat)) {
            $serializer->serializeString(self::$SCHEMA_DATA_FORMAT, $this->dataFormat->value, 0);
        }
        if (isset($this->s3Url)) {
            $serializer->serializeString(self::$SCHEMA_S3_URL, $this->s3Url, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dataFormat,
            1 => $this->s3Url,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dataFormat,
            $this->s3Url
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
