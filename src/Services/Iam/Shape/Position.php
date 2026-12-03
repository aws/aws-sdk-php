<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the row and column of a location of a Statement element in a policy document. This data type is used as a
 * member of the Statement type.
 */
final class Position implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#Position';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LINE;
    private static Schema $SCHEMA_COLUMN;

    public readonly int $line;
    public readonly int $column;

    /**
     * @param ?int $line The line containing the specified position in the document.
     * @param ?int $column The column in the line containing the specified position in the document.
     */
    public function __construct(
        ?int $line = null,
        ?int $column = null
    ) {
        $this->line = $line ?? 0;
        $this->column = $column ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::position();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LINE = $m[0];
        self::$SCHEMA_COLUMN = $m[1];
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
        $serializer->serializeInteger(self::$SCHEMA_LINE, $this->line, 0);
        $serializer->serializeInteger(self::$SCHEMA_COLUMN, $this->column, 1);
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->line,
            1 => $this->column,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->line,
            $this->column
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
