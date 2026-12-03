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
 * An object that contains details about the data source of the import job.
 */
final class ImportDataSource implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ImportDataSource';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_S3_URL;
    private static Schema $SCHEMA_DATA_FORMAT;

    public readonly ?DataFormat $dataFormat;

    /**
     * @param ?string $s3Url An Amazon S3 URL in the format s3:///.
     * @param ?DataFormat $dataFormat The data format of the import job's data source.
     */
    public function __construct(
        public readonly ?string $s3Url = null,
        DataFormat|string|null $dataFormat = null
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
        $s = Schemas::importDataSource();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_S3_URL = $m[0];
        self::$SCHEMA_DATA_FORMAT = $m[1];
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
        if (isset($this->s3Url)) {
            $serializer->serializeString(self::$SCHEMA_S3_URL, $this->s3Url, 0);
        }
        if (isset($this->dataFormat)) {
            $serializer->serializeString(self::$SCHEMA_DATA_FORMAT, $this->dataFormat->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->s3Url,
            1 => $this->dataFormat,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->s3Url,
            $this->dataFormat
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
