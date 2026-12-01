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
 * Describes the user or group to be added or removed from the list of create volume permissions for a volume.
 */
final class CreateVolumePermission implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVolumePermission';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_ID;
    private static Schema $SCHEMA_GROUP;

    public readonly ?PermissionGroup $group;

    /**
     * @param ?string $userId The ID of the Amazon Web Services account to be added or removed.
     * @param ?PermissionGroup $group The group to be added or removed. The possible value is all.
     */
    public function __construct(
        public readonly ?string $userId = null,
        PermissionGroup|string|null $group = null
    ) {
        $this->group = $group === null || $group instanceof PermissionGroup ? $group : PermissionGroup::fromValue($group);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVolumePermission();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_ID = $m[0];
        self::$SCHEMA_GROUP = $m[1];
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
        if (isset($this->userId)) {
            $serializer->serializeString(self::$SCHEMA_USER_ID, $this->userId, 0);
        }
        if (isset($this->group)) {
            $serializer->serializeString(self::$SCHEMA_GROUP, $this->group->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userId,
            1 => $this->group,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->userId,
            $this->group
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
