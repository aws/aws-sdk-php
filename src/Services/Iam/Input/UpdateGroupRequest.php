<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class UpdateGroupRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UpdateGroupRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_NEW_PATH;
    private static Schema $SCHEMA_NEW_GROUP_NAME;

    /**
     * @param ?string $groupName Name of the IAM group to update. If you're changing the name of the group, this is the
     *        original name. This parameter allows (through its regex pattern) a string of characters consisting of upper
     * and
     *        lowercase alphanumeric characters with no spaces. You can also include any of the following characters:
     * _+=,.@-
     * @param ?string $newPath New path for the IAM group. Only include this if changing the group's path. This parameter
     *        allows (through its regex pattern) a string of characters consisting of either a forward slash (/) by itself
     * or a
     *        string that must begin and end with forward slashes. In addition, it can contain any ASCII character from the
     * !
     *        (\u0021) through the DEL character (\u007F), including most punctuation characters, digits, and upper and
     * lowercased
     *        letters.
     * @param ?string $newGroupName New name for the IAM group. Only include this if changing the group's name. IAM user,
     *        group, role, and policy names must be unique within the account. Names are not distinguished by case. For
     * example,
     *        you cannot create resources named both "MyResource" and "myresource".
     */
    public function __construct(
        public readonly ?string $groupName = null,
        public readonly ?string $newPath = null,
        public readonly ?string $newGroupName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateGroupRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_NAME = $m[0];
        self::$SCHEMA_NEW_PATH = $m[1];
        self::$SCHEMA_NEW_GROUP_NAME = $m[2];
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
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 0);
        }
        if (isset($this->newPath)) {
            $serializer->serializeString(self::$SCHEMA_NEW_PATH, $this->newPath, 1);
        }
        if (isset($this->newGroupName)) {
            $serializer->serializeString(self::$SCHEMA_NEW_GROUP_NAME, $this->newGroupName, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupName,
            1 => $this->newPath,
            2 => $this->newGroupName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupName,
            $this->newPath,
            $this->newGroupName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
