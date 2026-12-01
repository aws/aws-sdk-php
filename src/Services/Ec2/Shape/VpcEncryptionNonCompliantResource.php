<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a resource that is not compliant with VPC encryption requirements. For more information, see Enforce VPC
 * encryption in transit in the Amazon VPC User Guide.
 */
final class VpcEncryptionNonCompliantResource implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcEncryptionNonCompliantResource';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_IS_EXCLUDABLE;

    /**
     * @param ?string $id The ID of the non-compliant resource.
     * @param ?string $type The type of the non-compliant resource.
     * @param ?string $description A description of the non-compliant resource.
     * @param ?bool $isExcludable Indicates whether the resource can be excluded from encryption enforcement.
     */
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $type = null,
        public readonly ?string $description = null,
        public readonly ?bool $isExcludable = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcEncryptionNonCompliantResource();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_IS_EXCLUDABLE = $m[3];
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
        if (isset($this->id)) {
            $serializer->serializeString(self::$SCHEMA_ID, $this->id, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->isExcludable)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_EXCLUDABLE, $this->isExcludable, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->id,
            1 => $this->type,
            2 => $this->description,
            3 => $this->isExcludable,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->id,
            $this->type,
            $this->description,
            $this->isExcludable
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
