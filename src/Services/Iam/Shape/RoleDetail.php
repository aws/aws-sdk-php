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
 * Contains information about an IAM role, including all of the role's policies. This data type is used as a response
 * element in the GetAccountAuthorizationDetails operation.
 */
final class RoleDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#RoleDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_ROLE_NAME;
    private static Schema $SCHEMA_ROLE_ID;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT;
    private static Schema $SCHEMA_INSTANCE_PROFILE_LIST;
    private static Schema $SCHEMA_ROLE_POLICY_LIST;
    private static Schema $SCHEMA_ATTACHED_MANAGED_POLICIES;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_ROLE_LAST_USED;

    /**
     * @param ?string $path The path to the role. For more information about paths, see IAM identifiers in the IAM User
     *        Guide.
     * @param ?string $roleName The friendly name that identifies the role.
     * @param ?string $roleId The stable and unique string identifying the role. For more information about IDs, see IAM
     *        identifiers in the IAM User Guide.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the role was created.
     * @param ?string $assumeRolePolicyDocument The trust policy that grants permission to assume the role.
     * @param list<\Aws\Services\Iam\Shape\InstanceProfile>|null $instanceProfileList
     * @param list<\Aws\Services\Iam\Shape\PolicyDetail>|null $rolePolicyList
     * @param list<\Aws\Services\Iam\Shape\AttachedPolicy>|null $attachedManagedPolicies
     * @param ?AttachedPermissionsBoundary $permissionsBoundary The ARN of the policy used to set the permissions boundary
     *        for the role. For more information about permissions boundaries, see Permissions boundaries for IAM identities
     * in the
     *        IAM User Guide.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     * @param ?RoleLastUsed $roleLastUsed Contains information about the last time that an IAM role was used. This includes
     *        the date and time and the Region in which the role was last used. Activity is only reported for the trailing
     * 400
     *        days. This period can be shorter if your Region began supporting these features within the last year. The role
     * might
     *        have been used more than 400 days ago. For more information, see Regions where data is tracked in the IAM User
     * Guide.
     */
    public function __construct(
        public readonly ?string $path = null,
        public readonly ?string $roleName = null,
        public readonly ?string $roleId = null,
        public readonly ?string $arn = null,
        public readonly ?float $createDate = null,
        public readonly ?string $assumeRolePolicyDocument = null,
        public readonly ?array $instanceProfileList = null,
        public readonly ?array $rolePolicyList = null,
        public readonly ?array $attachedManagedPolicies = null,
        public readonly ?AttachedPermissionsBoundary $permissionsBoundary = null,
        public readonly ?array $tags = null,
        public readonly ?RoleLastUsed $roleLastUsed = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::roleDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PATH = $m[0];
        self::$SCHEMA_ROLE_NAME = $m[1];
        self::$SCHEMA_ROLE_ID = $m[2];
        self::$SCHEMA_ARN = $m[3];
        self::$SCHEMA_CREATE_DATE = $m[4];
        self::$SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT = $m[5];
        self::$SCHEMA_INSTANCE_PROFILE_LIST = $m[6];
        self::$SCHEMA_ROLE_POLICY_LIST = $m[7];
        self::$SCHEMA_ATTACHED_MANAGED_POLICIES = $m[8];
        self::$SCHEMA_PERMISSIONS_BOUNDARY = $m[9];
        self::$SCHEMA_TAGS = $m[10];
        self::$SCHEMA_ROLE_LAST_USED = $m[11];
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
        if (isset($this->roleName)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_NAME, $this->roleName, 1);
        }
        if (isset($this->roleId)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_ID, $this->roleId, 2);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 3);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 4);
        }
        if (isset($this->assumeRolePolicyDocument)) {
            $serializer->serializeString(self::$SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT, $this->assumeRolePolicyDocument, 5);
        }
        if (isset($this->instanceProfileList)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_PROFILE_LIST, $this->instanceProfileList, 6);
        }
        if (isset($this->rolePolicyList)) {
            $serializer->serializeList(self::$SCHEMA_ROLE_POLICY_LIST, $this->rolePolicyList, 7);
        }
        if (isset($this->attachedManagedPolicies)) {
            $serializer->serializeList(self::$SCHEMA_ATTACHED_MANAGED_POLICIES, $this->attachedManagedPolicies, 8);
        }
        if (isset($this->permissionsBoundary)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSIONS_BOUNDARY, $this->permissionsBoundary, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
        if (isset($this->roleLastUsed)) {
            $serializer->serializeStruct(self::$SCHEMA_ROLE_LAST_USED, $this->roleLastUsed, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->path,
            1 => $this->roleName,
            2 => $this->roleId,
            3 => $this->arn,
            4 => $this->createDate,
            5 => $this->assumeRolePolicyDocument,
            6 => $this->instanceProfileList,
            7 => $this->rolePolicyList,
            8 => $this->attachedManagedPolicies,
            9 => $this->permissionsBoundary,
            10 => $this->tags,
            11 => $this->roleLastUsed,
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
            $this->roleName,
            $this->roleId,
            $this->arn,
            $this->createDate,
            $this->assumeRolePolicyDocument,
            $this->instanceProfileList,
            $this->rolePolicyList,
            $this->attachedManagedPolicies,
            $this->permissionsBoundary,
            $this->tags,
            $this->roleLastUsed
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
