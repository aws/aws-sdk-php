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

final class CreateLoginProfileRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateLoginProfileRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_PASSWORD;
    private static Schema $SCHEMA_PASSWORD_RESET_REQUIRED;
    private static Schema $SCHEMA_MAX_SIGNIN_SESSION_DURATION;

    /**
     * @param ?string $userName The name of the IAM user to create a password for. The user must already exist. This
     *        parameter is optional. If no user name is included, it defaults to the principal making the request. When you
     * make
     *        this request with root user credentials, you must use an AssumeRoot session to omit the user name. This
     * parameter
     *        allows (through its regex pattern) a string of characters consisting of upper and lowercase alphanumeric
     * characters
     *        with no spaces. You can also include any of the following characters: _+=,.@-
     * @param ?string $password The new password for the user. This parameter must be omitted when you make the request with
     *        an AssumeRoot session. It is required in all other cases. The regex pattern that is used to validate this
     * parameter
     *        is a string of characters. That string can include almost any printable ASCII character from the space
     * (\u0020)
     *        through the end of the ASCII character range (\u00FF). You can also include the tab (\u0009), line feed
     * (\u000A), and
     *        carriage return (\u000D) characters. Any of these characters are valid in a password. However, many tools,
     * such as
     *        the Amazon Web Services Management Console, might restrict the ability to type certain characters because they
     * have
     *        special meaning within that tool.
     * @param ?bool $passwordResetRequired Specifies whether the user is required to set a new password on next sign-in.
     * @param ?int $maxSigninSessionDuration The maximum duration (in seconds) of an Amazon Web Services Sign-In session
     *        that uses this login profile, which is the IAM user's user name and password. This setting can have a value
     * from 1
     *        hour (3600 seconds) to 90 days (7776000 seconds), inclusive. If you do not specify a value, the setting
     * remains unset
     *        and the existing sign-in session behavior applies. This setting applies only to sessions created through
     * OAuth-based
     *        flows (signin:CreateOAuth2Token). It does not affect Amazon Web Services Management Console browser sessions
     * or
     *        traditional STS sessions. This setting is not supported for the root user.
     */
    public function __construct(
        public readonly ?string $userName = null,
        /** @sensitive */
        public readonly ?string $password = null,
        public readonly ?bool $passwordResetRequired = null,
        public readonly ?int $maxSigninSessionDuration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createLoginProfileRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_PASSWORD = $m[1];
        self::$SCHEMA_PASSWORD_RESET_REQUIRED = $m[2];
        self::$SCHEMA_MAX_SIGNIN_SESSION_DURATION = $m[3];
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
            $this->maxSigninSessionDuration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
