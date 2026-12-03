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
 * Contains details about the specified entity (user or role). This data type is an element of the EntityDetails object.
 */
final class EntityInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#EntityInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_PATH;

    public readonly ?policyOwnerEntityType $type;

    /**
     * @param ?string $name The name of the entity (user or role).
     * @param ?policyOwnerEntityType $type The type of entity (user or role).
     * @param ?string $id The identifier of the entity (user or role).
     * @param ?string $path The path to the entity (user or role). For more information about paths, see IAM identifiers in
     *        the IAM User Guide.
     */
    public function __construct(
        public readonly ?string $arn = null,
        public readonly ?string $name = null,
        policyOwnerEntityType|string|null $type = null,
        public readonly ?string $id = null,
        public readonly ?string $path = null
    ) {
        $this->type = $type === null || $type instanceof policyOwnerEntityType ? $type : policyOwnerEntityType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::entityInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARN = $m[0];
        self::$SCHEMA_NAME = $m[1];
        self::$SCHEMA_TYPE = $m[2];
        self::$SCHEMA_ID = $m[3];
        self::$SCHEMA_PATH = $m[4];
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
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 0);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 1);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 2);
        }
        if (isset($this->id)) {
            $serializer->serializeString(self::$SCHEMA_ID, $this->id, 3);
        }
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->arn,
            1 => $this->name,
            2 => $this->type,
            3 => $this->id,
            4 => $this->path,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->arn,
            $this->name,
            $this->type,
            $this->id,
            $this->path
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
