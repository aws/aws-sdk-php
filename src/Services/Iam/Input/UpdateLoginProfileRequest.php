<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class UpdateLoginProfileRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UpdateLoginProfileRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_PASSWORD;
    private static Schema $SCHEMA_PASSWORD_RESET_REQUIRED;
    private static Schema $SCHEMA_MAX_SIGNIN_SESSION_DURATION;
    private static Schema $SCHEMA_RESET_MAX_SIGNIN_SESSION_DURATION;

    /**
     * @param ?string $userName The name of the user whose password you want to update. This parameter allows (through its
     *        regex pattern) a string of characters consisting of upper and lowercase alphanumeric characters with no
     * spaces. You
     *        can also include any of the following characters: _+=,.@-
     * @param ?string $password The new password for the specified IAM user. The regex pattern used to validate this
     *        parameter is a string of characters consisting of the following: Any printable ASCII character ranging from
     * the space
     *        character (\u0020) through the end of the ASCII character range The printable characters in the Basic Latin
     * and
     *        Latin-1 Supplement character set (through \u00FF) The special characters tab (\u0009), line feed (\u000A), and
     *        carriage return (\u000D) However, the format can be further restricted by the account administrator by setting
     * a
     *        password policy on the Amazon Web Services account. For more information, see UpdateAccountPasswordPolicy.
     * @param ?bool $passwordResetRequired Allows this new password to be used only once by requiring the specified IAM user
     *        to set a new password on next sign-in.
     * @param ?int $maxSigninSessionDuration The maximum duration (in seconds) of an Amazon Web Services Sign-In session
     *        that uses the specified IAM user's login profile (user name and password). This setting can have a value from
     * 1 hour
     *        (3600 seconds) to 90 days (7776000 seconds), inclusive. This setting applies only to sessions created through
     *        OAuth-based flows (signin:CreateOAuth2Token). It does not affect Amazon Web Services Management Console
     * browser
     *        sessions or traditional STS sessions. If you omit both this parameter and ResetMaxSigninSessionDuration, the
     * current
     *        setting is unchanged. You cannot specify this parameter and set ResetMaxSigninSessionDuration to true in the
     * same
     *        request. If you update only the sign-in session duration, the user's password and PasswordResetRequired
     * setting do
     *        not change. Changes to this setting apply to new sign-in sessions. Sessions that are already established are
     * not
     *        affected. This setting is not supported for the root user.
     * @param ?bool $resetMaxSigninSessionDuration Specifies whether to clear the maximum sign-in session duration on the
     *        specified IAM user's login profile. Set this value to true to return the setting to its unset state, so that
     * the
     *        existing sign-in session behavior applies. If you set this value to false or omit it, the current setting is
     * not
     *        cleared. You cannot set this value to true and specify MaxSigninSessionDuration in the same request. Clearing
     * a
     *        setting that is already unset has no effect.
     */
    public function __construct(
        public readonly ?string $userName = null,
        /** @sensitive */
        public readonly ?string $password = null,
        public readonly ?bool $passwordResetRequired = null,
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
        $s = Schemas::updateLoginProfileRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_PASSWORD = $m[1];
        self::$SCHEMA_PASSWORD_RESET_REQUIRED = $m[2];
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
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 0);
        }
        if (isset($this->password)) {
            $serializer->serializeString(self::$SCHEMA_PASSWORD, $this->password, 1);
        }
        if (isset($this->passwordResetRequired)) {
            $serializer->serializeBoolean(self::$SCHEMA_PASSWORD_RESET_REQUIRED, $this->passwordResetRequired, 2);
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
            0 => $this->userName,
            1 => $this->password,
            2 => $this->passwordResetRequired,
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
            $this->userName,
            $this->password,
            $this->passwordResetRequired,
            $this->maxSigninSessionDuration,
            $this->resetMaxSigninSessionDuration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
