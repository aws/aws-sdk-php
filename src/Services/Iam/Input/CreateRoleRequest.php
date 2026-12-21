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

final class CreateRoleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateRoleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROLE_NAME;
    private static Schema $SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_MAX_SESSION_DURATION;
    private static Schema $SCHEMA_MAX_SIGNIN_SESSION_DURATION;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $roleName The name of the role to create. IAM user, group, role, and policy names must be unique
     *        within the account. Names are not distinguished by case. For example, you cannot create resources named both
     *        "MyResource" and "myresource". This parameter allows (through its regex pattern) a string of characters
     * consisting of
     *        upper and lowercase alphanumeric characters with no spaces. You can also include any of the following
     * characters:
     *        _+=,.@-
     * @param ?string $assumeRolePolicyDocument The trust relationship policy document that grants an entity permission to
     *        assume the role. In IAM, you must provide a JSON policy that has been converted to a string. However, for
     *        CloudFormation templates formatted in YAML, you can provide the policy in JSON or YAML format. CloudFormation
     * always
     *        converts a YAML policy to JSON format before submitting it to IAM. The regex pattern used to validate this
     * parameter
     *        is a string of characters consisting of the following: Any printable ASCII character ranging from the space
     * character
     *        (\u0020) through the end of the ASCII character range The printable characters in the Basic Latin and Latin-1
     *        Supplement character set (through \u00FF) The special characters tab (\u0009), line feed (\u000A), and
     * carriage
     *        return (\u000D) Upon success, the response includes the same trust policy in JSON format.
     * @param ?string $path The path to the role. For more information about paths, see IAM Identifiers in the IAM User
     *        Guide. This parameter is optional. If it is not included, it defaults to a slash (/). This parameter allows
     * (through
     *        its regex pattern) a string of characters consisting of either a forward slash (/) by itself or a string that
     * must
     *        begin and end with forward slashes. In addition, it can contain any ASCII character from the ! (\u0021)
     * through the
     *        DEL character (\u007F), including most punctuation characters, digits, and upper and lowercased letters.
     * @param ?string $description A description of the role.
     * @param ?int $maxSessionDuration The maximum session duration (in seconds) that you want to set for the specified
     *        role. If you do not specify a value for this setting, the default value of one hour is applied. This setting
     * can have
     *        a value from 1 hour to 12 hours. Anyone who assumes the role from the CLI or API can use the DurationSeconds
     * API
     *        parameter or the duration-seconds CLI parameter to request a longer session. The MaxSessionDuration setting
     *        determines the maximum duration that can be requested using the DurationSeconds parameter. If users don't
     * specify a
     *        value for the DurationSeconds parameter, their security credentials are valid for one hour by default. This
     * applies
     *        when you use the AssumeRole* API operations or the assume-role* CLI operations but does not apply when you use
     * those
     *        operations to create a console URL. For more information, see Using IAM roles in the IAM User Guide.
     * @param ?int $maxSigninSessionDuration The maximum Amazon Web Services Sign-In duration (in seconds) for users who
     *        authenticate with the specified role through OAuth-based flows (signin:CreateOAuth2Token), such as the AWS CLI
     * (aws
     *        login), Amazon Web Services SDKs, and MCP clients. This setting does not affect Amazon Web Services Management
     *        Console browser sessions or traditional STS sessions. This setting can have a value from 1 hour (3600 seconds)
     * to 90
     *        days (7776000 seconds), inclusive. This setting is independent of MaxSessionDuration. If this parameter is not
     * set,
     *        the default session duration equals the role's MaxSessionDuration.
     * @param ?string $permissionsBoundary The ARN of the managed policy that is used to set the permissions boundary for
     *        the role. A permissions boundary policy defines the maximum permissions that identity-based policies can grant
     * to an
     *        entity, but does not grant permissions. Permissions boundaries do not define the maximum permissions that a
     *        resource-based policy can grant to an entity. To learn more, see Permissions boundaries for IAM entities in
     * the IAM
     *        User Guide. For more information about policy types, see Policy types in the IAM User Guide.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $roleName = null,
        public readonly ?string $assumeRolePolicyDocument = null,
        public readonly ?string $path = null,
        public readonly ?string $description = null,
        public readonly ?int $maxSessionDuration = null,
        public readonly ?int $maxSigninSessionDuration = null,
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
        $s = Schemas::createRoleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROLE_NAME = $m[0];
        self::$SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT = $m[1];
        self::$SCHEMA_PATH = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_MAX_SESSION_DURATION = $m[4];
        self::$SCHEMA_MAX_SIGNIN_SESSION_DURATION = $m[5];
        self::$SCHEMA_PERMISSIONS_BOUNDARY = $m[6];
        self::$SCHEMA_TAGS = $m[7];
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
        if (isset($this->roleName)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_NAME, $this->roleName, 0);
        }
        if (isset($this->assumeRolePolicyDocument)) {
            $serializer->serializeString(self::$SCHEMA_ASSUME_ROLE_POLICY_DOCUMENT, $this->assumeRolePolicyDocument, 1);
        }
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->maxSessionDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SESSION_DURATION, $this->maxSessionDuration, 4);
        }
        if (isset($this->maxSigninSessionDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SIGNIN_SESSION_DURATION, $this->maxSigninSessionDuration, 5);
        }
        if (isset($this->permissionsBoundary)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSIONS_BOUNDARY, $this->permissionsBoundary, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->roleName,
            1 => $this->assumeRolePolicyDocument,
            2 => $this->path,
            3 => $this->description,
            4 => $this->maxSessionDuration,
            5 => $this->maxSigninSessionDuration,
            6 => $this->permissionsBoundary,
            7 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->roleName,
            $this->assumeRolePolicyDocument,
            $this->path,
            $this->description,
            $this->maxSessionDuration,
            $this->maxSigninSessionDuration,
            $this->permissionsBoundary,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
