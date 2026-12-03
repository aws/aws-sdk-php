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
 * Contains information about a condition context key. It includes the name of the key and specifies the value (or
 * values, if the context key supports multiple values) to use in the simulation. This information is used when
 * evaluating the Condition elements of the input policies. This data type is used as an input parameter to
 * SimulateCustomPolicy and SimulatePrincipalPolicy.
 */
final class ContextEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ContextEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTEXT_KEY_NAME;
    private static Schema $SCHEMA_CONTEXT_KEY_VALUES;
    private static Schema $SCHEMA_CONTEXT_KEY_TYPE;

    public readonly ?ContextKeyTypeEnum $contextKeyType;

    /**
     * @param ?string $contextKeyName The full name of a condition context key, including the service prefix. For example,
     *        aws:SourceIp or s3:VersionId.
     * @param list<string>|null $contextKeyValues
     * @param ?ContextKeyTypeEnum $contextKeyType The data type of the value (or values) specified in the ContextKeyValues
     *        parameter.
     */
    public function __construct(
        public readonly ?string $contextKeyName = null,
        public readonly ?array $contextKeyValues = null,
        ContextKeyTypeEnum|string|null $contextKeyType = null
    ) {
        $this->contextKeyType = $contextKeyType === null || $contextKeyType instanceof ContextKeyTypeEnum ? $contextKeyType : ContextKeyTypeEnum::fromValue($contextKeyType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contextEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTEXT_KEY_NAME = $m[0];
        self::$SCHEMA_CONTEXT_KEY_VALUES = $m[1];
        self::$SCHEMA_CONTEXT_KEY_TYPE = $m[2];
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
        if (isset($this->contextKeyName)) {
            $serializer->serializeString(self::$SCHEMA_CONTEXT_KEY_NAME, $this->contextKeyName, 0);
        }
        if (isset($this->contextKeyValues)) {
            $serializer->serializeList(self::$SCHEMA_CONTEXT_KEY_VALUES, $this->contextKeyValues, 1);
        }
        if (isset($this->contextKeyType)) {
            $serializer->serializeString(self::$SCHEMA_CONTEXT_KEY_TYPE, $this->contextKeyType->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->contextKeyName,
            1 => $this->contextKeyValues,
            2 => $this->contextKeyType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->contextKeyName,
            $this->contextKeyValues,
            $this->contextKeyType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
