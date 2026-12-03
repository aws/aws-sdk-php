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
 * Contains information about an IAM user, including all the user's policies and all the IAM groups the user is in. This
 * data type is used as a response element in the GetAccountAuthorizationDetails operation.
 */
final class UserDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UserDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_USER_ID;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_USER_POLICY_LIST;
    private static Schema $SCHEMA_GROUP_LIST;
    private static Schema $SCHEMA_ATTACHED_MANAGED_POLICIES;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $path The path to the user. For more information about paths, see IAM identifiers in the IAM User
     *        Guide.
     * @param ?string $userName The friendly name identifying the user.
     * @param ?string $userId The stable and unique string identifying the user. For more information about IDs, see IAM
     *        identifiers in the IAM User Guide.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the user was created.
     * @param list<\Aws\Services\Iam\Shape\PolicyDetail>|null $userPolicyList
     * @param list<string>|null $groupList
     * @param list<\Aws\Services\Iam\Shape\AttachedPolicy>|null $attachedManagedPolicies
     * @param ?AttachedPermissionsBoundary $permissionsBoundary The ARN of the policy used to set the permissions boundary
     *        for the user. For more information about permissions boundaries, see Permissions boundaries for IAM identities
     * in the
     *        IAM User Guide.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $path = null,
        public readonly ?string $userName = null,
        public readonly ?string $userId = null,
        public readonly ?string $arn = null,
        public readonly ?float $createDate = null,
        public readonly ?array $userPolicyList = null,
        public readonly ?array $groupList = null,
        public readonly ?array $attachedManagedPolicies = null,
        public readonly ?AttachedPermissionsBoundary $permissionsBoundary = null,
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
        $s = Schemas::userDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PATH = $m[0];
        self::$SCHEMA_USER_NAME = $m[1];
        self::$SCHEMA_USER_ID = $m[2];
        self::$SCHEMA_ARN = $m[3];
        self::$SCHEMA_CREATE_DATE = $m[4];
        self::$SCHEMA_USER_POLICY_LIST = $m[5];
        self::$SCHEMA_GROUP_LIST = $m[6];
        self::$SCHEMA_ATTACHED_MANAGED_POLICIES = $m[7];
        self::$SCHEMA_PERMISSIONS_BOUNDARY = $m[8];
        self::$SCHEMA_TAGS = $m[9];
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
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 0);
        }
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 1);
        }
        if (isset($this->userId)) {
            $serializer->serializeString(self::$SCHEMA_USER_ID, $this->userId, 2);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 3);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 4);
        }
        if (isset($this->userPolicyList)) {
            $serializer->serializeList(self::$SCHEMA_USER_POLICY_LIST, $this->userPolicyList, 5);
        }
        if (isset($this->groupList)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_LIST, $this->groupList, 6);
        }
        if (isset($this->attachedManagedPolicies)) {
            $serializer->serializeList(self::$SCHEMA_ATTACHED_MANAGED_POLICIES, $this->attachedManagedPolicies, 7);
        }
        if (isset($this->permissionsBoundary)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSIONS_BOUNDARY, $this->permissionsBoundary, 8);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->path,
            1 => $this->userName,
            2 => $this->userId,
            3 => $this->arn,
            4 => $this->createDate,
            5 => $this->userPolicyList,
            6 => $this->groupList,
            7 => $this->attachedManagedPolicies,
            8 => $this->permissionsBoundary,
            9 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->path,
            $this->userName,
            $this->userId,
            $this->arn,
            $this->createDate,
            $this->userPolicyList,
            $this->groupList,
            $this->attachedManagedPolicies,
            $this->permissionsBoundary,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
