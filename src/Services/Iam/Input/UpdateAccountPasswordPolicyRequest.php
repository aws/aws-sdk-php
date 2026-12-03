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

final class UpdateAccountPasswordPolicyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MINIMUM_PASSWORD_LENGTH;
    private static Schema $SCHEMA_REQUIRE_SYMBOLS;
    private static Schema $SCHEMA_REQUIRE_NUMBERS;
    private static Schema $SCHEMA_REQUIRE_UPPERCASE_CHARACTERS;
    private static Schema $SCHEMA_REQUIRE_LOWERCASE_CHARACTERS;
    private static Schema $SCHEMA_ALLOW_USERS_TO_CHANGE_PASSWORD;
    private static Schema $SCHEMA_MAX_PASSWORD_AGE;
    private static Schema $SCHEMA_PASSWORD_REUSE_PREVENTION;
    private static Schema $SCHEMA_HARD_EXPIRY;

    /**
     * @param ?int $minimumPasswordLength The minimum number of characters allowed in an IAM user password. If you do not
     *        specify a value for this parameter, then the operation uses the default value of 6.
     * @param ?bool $requireSymbols Specifies whether IAM user passwords must contain at least one of the following
     *        non-alphanumeric characters: ! @ # $ % ^ &amp; * ( ) _ + - = [ ] { } | ' If you do not specify a value for
     * this
     *        parameter, then the operation uses the default value of false. The result is that passwords do not require at
     * least
     *        one symbol character.
     * @param ?bool $requireNumbers Specifies whether IAM user passwords must contain at least one numeric character (0 to
     *        9). If you do not specify a value for this parameter, then the operation uses the default value of false. The
     * result
     *        is that passwords do not require at least one numeric character.
     * @param ?bool $requireUppercaseCharacters Specifies whether IAM user passwords must contain at least one uppercase
     *        character from the ISO basic Latin alphabet (A to Z). If you do not specify a value for this parameter, then
     * the
     *        operation uses the default value of false. The result is that passwords do not require at least one uppercase
     *        character.
     * @param ?bool $requireLowercaseCharacters Specifies whether IAM user passwords must contain at least one lowercase
     *        character from the ISO basic Latin alphabet (a to z). If you do not specify a value for this parameter, then
     * the
     *        operation uses the default value of false. The result is that passwords do not require at least one lowercase
     *        character.
     * @param ?bool $allowUsersToChangePassword Allows all IAM users in your account to use the Amazon Web Services
     *        Management Console to change their own passwords. For more information, see Permitting IAM users to change
     * their own
     *        passwords in the IAM User Guide. If you do not specify a value for this parameter, then the operation uses the
     *        default value of false. The result is that IAM users in the account do not automatically have permissions to
     * change
     *        their own password.
     * @param ?int $maxPasswordAge The number of days that an IAM user password is valid. If you do not specify a value for
     *        this parameter, then the operation uses the default value of 0. The result is that IAM user passwords never
     * expire.
     * @param ?int $passwordReusePrevention Specifies the number of previous passwords that IAM users are prevented from
     *        reusing. If you do not specify a value for this parameter, then the operation uses the default value of 0. The
     * result
     *        is that IAM users are not prevented from reusing previous passwords.
     * @param ?bool $hardExpiry Prevents IAM users who are accessing the account via the Amazon Web Services Management
     *        Console from setting a new console password after their password has expired. The IAM user cannot access the
     * console
     *        until an administrator resets the password. If you do not specify a value for this parameter, then the
     * operation uses
     *        the default value of false. The result is that IAM users can change their passwords after they expire and
     * continue to
     *        sign in as the user. In the Amazon Web Services Management Console, the custom password policy option Allow
     * users to
     *        change their own password gives IAM users permissions to iam:ChangePassword for only their user and to the
     *        iam:GetAccountPasswordPolicy action. This option does not attach a permissions policy to each user, rather the
     *        permissions are applied at the account-level for all users by IAM. IAM users with iam:ChangePassword
     * permission and
     *        active access keys can reset their own expired console password using the CLI or API.
     */
    public function __construct(
        public readonly ?int $minimumPasswordLength = null,
        public readonly ?bool $requireSymbols = null,
        public readonly ?bool $requireNumbers = null,
        public readonly ?bool $requireUppercaseCharacters = null,
        public readonly ?bool $requireLowercaseCharacters = null,
        public readonly ?bool $allowUsersToChangePassword = null,
        public readonly ?int $maxPasswordAge = null,
        public readonly ?int $passwordReusePrevention = null,
        public readonly ?bool $hardExpiry = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateAccountPasswordPolicyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MINIMUM_PASSWORD_LENGTH = $m[0];
        self::$SCHEMA_REQUIRE_SYMBOLS = $m[1];
        self::$SCHEMA_REQUIRE_NUMBERS = $m[2];
        self::$SCHEMA_REQUIRE_UPPERCASE_CHARACTERS = $m[3];
        self::$SCHEMA_REQUIRE_LOWERCASE_CHARACTERS = $m[4];
        self::$SCHEMA_ALLOW_USERS_TO_CHANGE_PASSWORD = $m[5];
        self::$SCHEMA_MAX_PASSWORD_AGE = $m[6];
        self::$SCHEMA_PASSWORD_REUSE_PREVENTION = $m[7];
        self::$SCHEMA_HARD_EXPIRY = $m[8];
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
        if (isset($this->minimumPasswordLength)) {
            $serializer->serializeInteger(self::$SCHEMA_MINIMUM_PASSWORD_LENGTH, $this->minimumPasswordLength, 0);
        }
        if (isset($this->requireSymbols)) {
            $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_SYMBOLS, $this->requireSymbols, 1);
        }
        if (isset($this->requireNumbers)) {
            $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_NUMBERS, $this->requireNumbers, 2);
        }
        if (isset($this->requireUppercaseCharacters)) {
            $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_UPPERCASE_CHARACTERS, $this->requireUppercaseCharacters, 3);
        }
        if (isset($this->requireLowercaseCharacters)) {
            $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_LOWERCASE_CHARACTERS, $this->requireLowercaseCharacters, 4);
        }
        if (isset($this->allowUsersToChangePassword)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_USERS_TO_CHANGE_PASSWORD, $this->allowUsersToChangePassword, 5);
        }
        if (isset($this->maxPasswordAge)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_PASSWORD_AGE, $this->maxPasswordAge, 6);
        }
        if (isset($this->passwordReusePrevention)) {
            $serializer->serializeInteger(self::$SCHEMA_PASSWORD_REUSE_PREVENTION, $this->passwordReusePrevention, 7);
        }
        if (isset($this->hardExpiry)) {
            $serializer->serializeBoolean(self::$SCHEMA_HARD_EXPIRY, $this->hardExpiry, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->minimumPasswordLength,
            1 => $this->requireSymbols,
            2 => $this->requireNumbers,
            3 => $this->requireUppercaseCharacters,
            4 => $this->requireLowercaseCharacters,
            5 => $this->allowUsersToChangePassword,
            6 => $this->maxPasswordAge,
            7 => $this->passwordReusePrevention,
            8 => $this->hardExpiry,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->minimumPasswordLength,
            $this->requireSymbols,
            $this->requireNumbers,
            $this->requireUppercaseCharacters,
            $this->requireLowercaseCharacters,
            $this->allowUsersToChangePassword,
            $this->maxPasswordAge,
            $this->passwordReusePrevention,
            $this->hardExpiry
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
