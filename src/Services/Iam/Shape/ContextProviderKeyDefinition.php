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
 * Defines a single mapping from a source key in the external identity provider's assertion or token to a target trusted
 * context key. This data type is used as a member of the ContextProvider data type.
 */
final class ContextProviderKeyDefinition implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ContextProviderKeyDefinition';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_KEY;
    private static Schema $SCHEMA_TARGET_KEY;

    /**
     * @param ?string $sourceKey The key in the external identity provider's assertion or token to read the value from. The
     *        key can contain only ASCII letters (A-Z, a-z), numbers (0-9), single spaces, and the following characters: _ .
     * : / =
     *        + - @ #. It can't start or end with a space or contain two spaces in a row.
     * @param ?string $targetKey The trusted context key to map the source value into. The key can contain only ASCII
     *        letters (A-Z, a-z), numbers (0-9), single spaces, and the following characters: _ . : / = + - @ #. It can't
     * start or
     *        end with a space or contain two spaces in a row.
     */
    public function __construct(
        public readonly ?string $sourceKey = null,
        public readonly ?string $targetKey = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contextProviderKeyDefinition();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_KEY = $m[0];
        self::$SCHEMA_TARGET_KEY = $m[1];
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
        if (isset($this->sourceKey)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_KEY, $this->sourceKey, 0);
        }
        if (isset($this->targetKey)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_KEY, $this->targetKey, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceKey,
            1 => $this->targetKey,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceKey,
            $this->targetKey
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
