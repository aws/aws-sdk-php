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

final class UpdateRoleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UpdateRoleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROLE_NAME;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_MAX_SESSION_DURATION;
    private static Schema $SCHEMA_MAX_SIGNIN_SESSION_DURATION;
    private static Schema $SCHEMA_RESET_MAX_SIGNIN_SESSION_DURATION;

    /**
     * @param ?string $roleName The name of the role that you want to modify.
     * @param ?string $description The new description that you want to apply to the specified role.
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
     *        operations to create a console URL. For more information, see Using IAM roles in the IAM User Guide. IAM role
     *        credentials provided by Amazon EC2 instances assigned to the role are not subject to the specified maximum
     * session
     *        duration.
     * @param ?int $maxSigninSessionDuration The maximum Amazon Web Services Sign-In duration (in seconds) for users who
     *        authenticate with the specified role through OAuth-based flows (signin:CreateOAuth2Token), such as the AWS CLI
     * (aws
     *        login), Amazon Web Services SDKs, and MCP clients. This setting does not affect Amazon Web Services Management
     *        Console browser sessions or traditional STS sessions. This setting can have a value from 1 hour (3600 seconds)
     * to 90
     *        days (7776000 seconds), inclusive, and overrides any value currently configured for the role. This setting is
     *        independent of MaxSessionDuration. If this parameter is not set, the default session duration equals the
     * role's
     *        MaxSessionDuration. If you omit both this parameter and ResetMaxSigninSessionDuration, the current setting is
     *        unchanged. You cannot specify this parameter and set ResetMaxSigninSessionDuration to true in the same
     * request.
     *        Changes to this setting apply to new sign-in sessions. Sessions that are already established are not affected.
     * You
     *        cannot set this value on a service-linked role.
     * @param ?bool $resetMaxSigninSessionDuration Specifies whether to clear the role's maximum sign-in session duration.
     *        Set this value to true to return the setting to its unset state, so that the existing sign-in session behavior
     *        applies. If you set this value to false or omit it, the current setting is not cleared. You cannot set this
     * value to
     *        true and specify MaxSigninSessionDuration in the same request. Clearing a setting that is already unset has no
     *        effect. You cannot reset this value on a service-linked role.
     */
    public function __construct(
        public readonly ?string $roleName = null,
        public readonly ?string $description = null,
        public readonly ?int $maxSessionDuration = null,
        public readonly ?int $maxSigninSessionDuration = null,
        public readonly ?bool $resetMaxSigninSessionDuration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateRoleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROLE_NAME = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_MAX_SESSION_DURATION = $m[2];
        self::$SCHEMA_MAX_SIGNIN_SESSION_DURATION = $m[3];
        self::$SCHEMA_RESET_MAX_SIGNIN_SESSION_DURATION = $m[4];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->maxSessionDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SESSION_DURATION, $this->maxSessionDuration, 2);
        }
        if (isset($this->maxSigninSessionDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SIGNIN_SESSION_DURATION, $this->maxSigninSessionDuration, 3);
        }
        if (isset($this->resetMaxSigninSessionDuration)) {
            $serializer->serializeBoolean(self::$SCHEMA_RESET_MAX_SIGNIN_SESSION_DURATION, $this->resetMaxSigninSessionDuration, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->roleName,
            1 => $this->description,
            2 => $this->maxSessionDuration,
            3 => $this->maxSigninSessionDuration,
            4 => $this->resetMaxSigninSessionDuration,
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
            $this->description,
            $this->maxSessionDuration,
            $this->maxSigninSessionDuration,
            $this->resetMaxSigninSessionDuration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
