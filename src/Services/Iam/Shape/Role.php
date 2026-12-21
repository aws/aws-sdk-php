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
 * Contains information about an IAM role. This structure is returned as a response element in several API operations
 * that interact with roles.
 */
final class Role implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#Role';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_ROLE_NAME;
    private static Schema $SCHEMA_ROLE_ID;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_MAX_SESSION_DURATION;
    private static Schema $SCHEMA_MAX_SIGNIN_SESSION_DURATION;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_ROLE_LAST_USED;
    private static Schema $SCHEMA_SOURCE_ROLE_TEMPLATE;

    /**
     * @param ?string $path The path to the role. For more information about paths, see IAM identifiers in the IAM User
     *        Guide.
     * @param ?string $roleName The friendly name that identifies the role.
     * @param ?string $roleId The stable and unique string identifying the role. For more information about IDs, see IAM
     *        identifiers in the IAM User Guide.
     * @param ?string $arn The Amazon Resource Name (ARN) specifying the role. For more information about ARNs and how to
     *        use them in policies, see IAM identifiers in the IAM User Guide guide.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the role was created.
     * @param ?string $assumeRolePolicyDocument The policy that grants an entity permission to assume the role.
     * @param ?string $description A description of the role that you provide.
     * @param ?int $maxSessionDuration The maximum session duration (in seconds) for the specified role. Anyone who uses the
     *        CLI, or API to assume the role can specify the duration using the optional DurationSeconds API parameter or
     *        duration-seconds CLI parameter.
     * @param ?int $maxSigninSessionDuration The maximum Amazon Web Services Sign-In duration (in seconds) for users who
     *        authenticate with the specified role through OAuth-based flows (signin:CreateOAuth2Token), such as the AWS CLI
     * (aws
     *        login), Amazon Web Services SDKs, and MCP clients. This setting does not affect Amazon Web Services Management
     *        Console browser sessions or traditional STS sessions. This setting is independent of MaxSessionDuration. If
     * this
     *        setting is not set, the existing session duration behavior applies.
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
     *        have been used more than 400 days ago. For more information, see Regions where data is tracked in the IAM user
     * Guide.
     * @param ?SourceRoleTemplate $sourceRoleTemplate Contains information about the role template that this role was
     *        created from. This member is present only for roles created with AcquireRole.
     */
    public function __construct(
        public readonly ?string $path = null,
        public readonly ?string $roleName = null,
        public readonly ?string $roleId = null,
        public readonly ?string $arn = null,
        public readonly ?float $createDate = null,
        public readonly ?string $assumeRolePolicyDocument = null,
        public readonly ?string $description = null,
        public readonly ?int $maxSessionDuration = null,
        public readonly ?int $maxSigninSessionDuration = null,
        public readonly ?AttachedPermissionsBoundary $permissionsBoundary = null,
        public readonly ?array $tags = null,
        public readonly ?RoleLastUsed $roleLastUsed = null,
        public readonly ?SourceRoleTemplate $sourceRoleTemplate = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::role();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PATH = $m[0];
        self::$SCHEMA_ROLE_NAME = $m[1];
        self::$SCHEMA_ROLE_ID = $m[2];
        self::$SCHEMA_ARN = $m[3];
        self::$SCHEMA_CREATE_DATE = $m[4];
        self::$SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_MAX_SESSION_DURATION = $m[7];
        self::$SCHEMA_MAX_SIGNIN_SESSION_DURATION = $m[8];
        self::$SCHEMA_PERMISSIONS_BOUNDARY = $m[9];
        self::$SCHEMA_TAGS = $m[10];
        self::$SCHEMA_ROLE_LAST_USED = $m[11];
        self::$SCHEMA_SOURCE_ROLE_TEMPLATE = $m[12];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
        if (isset($this->maxSessionDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SESSION_DURATION, $this->maxSessionDuration, 7);
        }
        if (isset($this->maxSigninSessionDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SIGNIN_SESSION_DURATION, $this->maxSigninSessionDuration, 8);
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
        if (isset($this->sourceRoleTemplate)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_ROLE_TEMPLATE, $this->sourceRoleTemplate, 12);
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
            6 => $this->description,
            7 => $this->maxSessionDuration,
            8 => $this->maxSigninSessionDuration,
            9 => $this->permissionsBoundary,
            10 => $this->tags,
            11 => $this->roleLastUsed,
            12 => $this->sourceRoleTemplate,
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
            $this->description,
            $this->maxSessionDuration,
            $this->maxSigninSessionDuration,
            $this->permissionsBoundary,
            $this->tags,
            $this->roleLastUsed,
            $this->sourceRoleTemplate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
