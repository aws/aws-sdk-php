<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ExportDataSource;
use Aws\Services\Sesv2\Shape\ExportDestination;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Represents a request to create an export job from a data source to a data destination.
 */
final class CreateExportJobRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateExportJobRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EXPORT_DATA_SOURCE;
    private static Schema $SCHEMA_EXPORT_DESTINATION;

    /**
     * @param ?ExportDataSource $exportDataSource The data source for the export job.
     * @param ?ExportDestination $exportDestination The destination for the export job. Specify only DataFormat. Do not
     *        include S3Url in this request. SES writes the export file to a location that it manages and returns the
     * download URL
     *        in GetExportJob.
     */
    public function __construct(
        public readonly ?ExportDataSource $exportDataSource = null,
        public readonly ?ExportDestination $exportDestination = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createExportJobRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EXPORT_DATA_SOURCE = $m[0];
        self::$SCHEMA_EXPORT_DESTINATION = $m[1];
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
        if (isset($this->exportDataSource)) {
            $serializer->serializeStruct(self::$SCHEMA_EXPORT_DATA_SOURCE, $this->exportDataSource, 0);
        }
        if (isset($this->exportDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_EXPORT_DESTINATION, $this->exportDestination, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->exportDataSource,
            1 => $this->exportDestination,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->exportDataSource,
            $this->exportDestination
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
