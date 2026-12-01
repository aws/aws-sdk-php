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
 * Describes modifications to the list of create volume permissions for a volume.
 */
final class CreateVolumePermissionModifications implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVolumePermissionModifications';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ADD;
    private static Schema $SCHEMA_REMOVE;

    /**
     * @param list<\Aws\Services\Ec2\Shape\CreateVolumePermission>|null $add
     * @param list<\Aws\Services\Ec2\Shape\CreateVolumePermission>|null $remove
     */
    public function __construct(
        public readonly ?array $add = null,
        public readonly ?array $remove = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVolumePermissionModifications();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ADD = $m[0];
        self::$SCHEMA_REMOVE = $m[1];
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
        if (isset($this->add)) {
            $serializer->serializeList(self::$SCHEMA_ADD, $this->add, 0);
        }
        if (isset($this->remove)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE, $this->remove, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->add,
            1 => $this->remove,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->add,
            $this->remove
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
