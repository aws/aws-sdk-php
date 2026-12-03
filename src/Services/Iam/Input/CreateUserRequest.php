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

final class CreateUserRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateUserRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $userName The name of the user to create. IAM user, group, role, and policy names must be unique
     *        within the account. Names are not distinguished by case. For example, you cannot create resources named both
     *        "MyResource" and "myresource".
     * @param ?string $path The path for the user name. For more information about paths, see IAM identifiers in the IAM
     *        User Guide. This parameter is optional. If it is not included, it defaults to a slash (/). This parameter
     * allows
     *        (through its regex pattern) a string of characters consisting of either a forward slash (/) by itself or a
     * string
     *        that must begin and end with forward slashes. In addition, it can contain any ASCII character from the !
     * (\u0021)
     *        through the DEL character (\u007F), including most punctuation characters, digits, and upper and lowercased
     * letters.
     * @param ?string $permissionsBoundary The ARN of the managed policy that is used to set the permissions boundary for
     *        the user. A permissions boundary policy defines the maximum permissions that identity-based policies can grant
     * to an
     *        entity, but does not grant permissions. Permissions boundaries do not define the maximum permissions that a
     *        resource-based policy can grant to an entity. To learn more, see Permissions boundaries for IAM entities in
     * the IAM
     *        User Guide. For more information about policy types, see Policy types in the IAM User Guide.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?string $path = null,
        public readonly ?string $permissionsBoundary = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createUserRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_PATH = $m[1];
        self::$SCHEMA_PERMISSIONS_BOUNDARY = $m[2];
        self::$SCHEMA_TAGS = $m[3];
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
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 0);
        }
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 1);
        }
        if (isset($this->permissionsBoundary)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSIONS_BOUNDARY, $this->permissionsBoundary, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->path,
            2 => $this->permissionsBoundary,
            3 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->userName,
            $this->path,
            $this->permissionsBoundary,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
