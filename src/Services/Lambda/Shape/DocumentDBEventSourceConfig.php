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
 * Specific configuration settings for a DocumentDB event source.
 */
final class DocumentDBEventSourceConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#DocumentDBEventSourceConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DATABASE_NAME;
    private static Schema $SCHEMA_COLLECTION_NAME;
    private static Schema $SCHEMA_FULL_DOCUMENT;

    public readonly ?FullDocument $fullDocument;

    /**
     * @param ?string $databaseName The name of the database to consume within the DocumentDB cluster.
     * @param ?string $collectionName The name of the collection to consume within the database. If you do not specify a
     *        collection, Lambda consumes all collections.
     * @param ?FullDocument $fullDocument Determines what DocumentDB sends to your event stream during document update
     *        operations. If set to UpdateLookup, DocumentDB sends a delta describing the changes, along with a copy of the
     * entire
     *        document. Otherwise, DocumentDB sends only a partial document that contains the changes.
     */
    public function __construct(
        public readonly ?string $databaseName = null,
        public readonly ?string $collectionName = null,
        FullDocument|string|null $fullDocument = null
    ) {
        $this->fullDocument = $fullDocument === null || $fullDocument instanceof FullDocument ? $fullDocument : FullDocument::fromValue($fullDocument);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::documentDBEventSourceConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DATABASE_NAME = $m[0];
        self::$SCHEMA_COLLECTION_NAME = $m[1];
        self::$SCHEMA_FULL_DOCUMENT = $m[2];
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
        if (isset($this->databaseName)) {
            $serializer->serializeString(self::$SCHEMA_DATABASE_NAME, $this->databaseName, 0);
        }
        if (isset($this->collectionName)) {
            $serializer->serializeString(self::$SCHEMA_COLLECTION_NAME, $this->collectionName, 1);
        }
        if (isset($this->fullDocument)) {
            $serializer->serializeString(self::$SCHEMA_FULL_DOCUMENT, $this->fullDocument->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->databaseName,
            1 => $this->collectionName,
            2 => $this->fullDocument,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->databaseName,
            $this->collectionName,
            $this->fullDocument
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
