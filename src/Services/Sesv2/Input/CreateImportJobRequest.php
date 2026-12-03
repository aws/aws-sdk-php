<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ImportDataSource;
use Aws\Services\Sesv2\Shape\ImportDestination;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to create an import job from a data source for a data destination.
 */
final class CreateImportJobRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateImportJobRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMPORT_DESTINATION;
    private static Schema $SCHEMA_IMPORT_DATA_SOURCE;

    /**
     * @param ?ImportDestination $importDestination The destination for the import job.
     * @param ?ImportDataSource $importDataSource The data source for the import job.
     */
    public function __construct(
        public readonly ?ImportDestination $importDestination = null,
        public readonly ?ImportDataSource $importDataSource = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createImportJobRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMPORT_DESTINATION = $m[0];
        self::$SCHEMA_IMPORT_DATA_SOURCE = $m[1];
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
        if (isset($this->importDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_IMPORT_DESTINATION, $this->importDestination, 0);
        }
        if (isset($this->importDataSource)) {
            $serializer->serializeStruct(self::$SCHEMA_IMPORT_DATA_SOURCE, $this->importDataSource, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->importDestination,
            1 => $this->importDataSource,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->importDestination,
            $this->importDataSource
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
