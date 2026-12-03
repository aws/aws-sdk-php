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
 * Defines a parameter that a role template accepts. You supply values for these parameters when you create a role with
 * AcquireRole.
 */
final class ParameterDefinition implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ParameterDefinition';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_IS_REQUIRED;
    private static Schema $SCHEMA_IMMUTABLE;
    private static Schema $SCHEMA_SUB_TYPE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DEFAULT_VALUE;

    public readonly ?parameterTypeType $type;
    public readonly bool $isRequired;
    public readonly bool $immutable;

    /**
     * @param ?string $name The name of the parameter.
     * @param ?parameterTypeType $type The data type of the parameter. Valid values are String, StringList, Number,
     *        NumberList, Arn, and ArnList.
     * @param ?bool $isRequired Specifies whether you must supply a value for the parameter when you create a role from the
     *        template.
     * @param ?bool $immutable Specifies whether you can change the parameter value after you create the role.
     * @param ?string $subType An optional subtype that further constrains the values that are allowed for the parameter.
     * @param ?string $description A description of the parameter.
     * @param ?string $defaultValue The value that the service uses for the parameter when you do not supply one.
     */
    public function __construct(
        public readonly ?string $name = null,
        parameterTypeType|string|null $type = null,
        ?bool $isRequired = null,
        ?bool $immutable = null,
        public readonly ?string $subType = null,
        public readonly ?string $description = null,
        public readonly ?string $defaultValue = null
    ) {
        $this->type = $type === null || $type instanceof parameterTypeType ? $type : parameterTypeType::fromValue($type);
        $this->isRequired = $isRequired ?? false;
        $this->immutable = $immutable ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::parameterDefinition();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_IS_REQUIRED = $m[2];
        self::$SCHEMA_IMMUTABLE = $m[3];
        self::$SCHEMA_SUB_TYPE = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_DEFAULT_VALUE = $m[6];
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
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 1);
        }
        $serializer->serializeBoolean(self::$SCHEMA_IS_REQUIRED, $this->isRequired, 2);
        $serializer->serializeBoolean(self::$SCHEMA_IMMUTABLE, $this->immutable, 3);
        if (isset($this->subType)) {
            $serializer->serializeString(self::$SCHEMA_SUB_TYPE, $this->subType, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
        if (isset($this->defaultValue)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_VALUE, $this->defaultValue, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->type,
            2 => $this->isRequired,
            3 => $this->immutable,
            4 => $this->subType,
            5 => $this->description,
            6 => $this->defaultValue,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->name,
            $this->type,
            $this->isRequired,
            $this->immutable,
            $this->subType,
            $this->description,
            $this->defaultValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
