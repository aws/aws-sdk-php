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
 * Contains information about the account password policy. This data type is used as a response element in the
 * GetAccountPasswordPolicy operation.
 */
final class PasswordPolicy implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#PasswordPolicy';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REQUIRE_SYMBOLS;
    private static Schema $SCHEMA_REQUIRE_NUMBERS;
    private static Schema $SCHEMA_REQUIRE_UPPERCASE_CHARACTERS;
    private static Schema $SCHEMA_REQUIRE_LOWERCASE_CHARACTERS;
    private static Schema $SCHEMA_ALLOW_USERS_TO_CHANGE_PASSWORD;
    private static Schema $SCHEMA_EXPIRE_PASSWORDS;
    private static Schema $SCHEMA_MINIMUM_PASSWORD_LENGTH;
    private static Schema $SCHEMA_MAX_PASSWORD_AGE;
    private static Schema $SCHEMA_PASSWORD_REUSE_PREVENTION;
    private static Schema $SCHEMA_HARD_EXPIRY;

    public readonly bool $requireSymbols;
    public readonly bool $requireNumbers;
    public readonly bool $requireUppercaseCharacters;
    public readonly bool $requireLowercaseCharacters;
    public readonly bool $allowUsersToChangePassword;
    public readonly bool $expirePasswords;

    /**
     * @param ?bool $requireSymbols Specifies whether IAM user passwords must contain at least one of the following symbols:
     *        ! @ # $ % ^ &amp; * ( ) _ + - = [ ] { } | '
     * @param ?bool $requireNumbers Specifies whether IAM user passwords must contain at least one numeric character (0 to
     *        9).
     * @param ?bool $requireUppercaseCharacters Specifies whether IAM user passwords must contain at least one uppercase
     *        character (A to Z).
     * @param ?bool $requireLowercaseCharacters Specifies whether IAM user passwords must contain at least one lowercase
     *        character (a to z).
     * @param ?bool $allowUsersToChangePassword Specifies whether IAM users are allowed to change their own password. Gives
     *        IAM users permissions to iam:ChangePassword for only their user and to the iam:GetAccountPasswordPolicy
     * action. This
     *        option does not attach a permissions policy to each user, rather the permissions are applied at the
     * account-level for
     *        all users by IAM.
     * @param ?bool $expirePasswords Indicates whether passwords in the account expire. Returns true if MaxPasswordAge
     *        contains a value greater than 0. Returns false if MaxPasswordAge is 0 or not present.
     * @param ?int $minimumPasswordLength Minimum length to require for IAM user passwords.
     * @param ?int $maxPasswordAge The number of days that an IAM user password is valid.
     * @param ?int $passwordReusePrevention Specifies the number of previous passwords that IAM users are prevented from
     *        reusing.
     * @param ?bool $hardExpiry Specifies whether IAM users are prevented from setting a new password via the Amazon Web
     *        Services Management Console after their password has expired. The IAM user cannot access the console until an
     *        administrator resets the password. IAM users with iam:ChangePassword permission and active access keys can
     * reset
     *        their own expired console password using the CLI or API.
     */
    public function __construct(
        ?bool $requireSymbols = null,
        ?bool $requireNumbers = null,
        ?bool $requireUppercaseCharacters = null,
        ?bool $requireLowercaseCharacters = null,
        ?bool $allowUsersToChangePassword = null,
        ?bool $expirePasswords = null,
        public readonly ?int $minimumPasswordLength = null,
        public readonly ?int $maxPasswordAge = null,
        public readonly ?int $passwordReusePrevention = null,
        public readonly ?bool $hardExpiry = null
    ) {
        $this->requireSymbols = $requireSymbols ?? false;
        $this->requireNumbers = $requireNumbers ?? false;
        $this->requireUppercaseCharacters = $requireUppercaseCharacters ?? false;
        $this->requireLowercaseCharacters = $requireLowercaseCharacters ?? false;
        $this->allowUsersToChangePassword = $allowUsersToChangePassword ?? false;
        $this->expirePasswords = $expirePasswords ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::passwordPolicy();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REQUIRE_SYMBOLS = $m[0];
        self::$SCHEMA_REQUIRE_NUMBERS = $m[1];
        self::$SCHEMA_REQUIRE_UPPERCASE_CHARACTERS = $m[2];
        self::$SCHEMA_REQUIRE_LOWERCASE_CHARACTERS = $m[3];
        self::$SCHEMA_ALLOW_USERS_TO_CHANGE_PASSWORD = $m[4];
        self::$SCHEMA_EXPIRE_PASSWORDS = $m[5];
        self::$SCHEMA_MINIMUM_PASSWORD_LENGTH = $m[6];
        self::$SCHEMA_MAX_PASSWORD_AGE = $m[7];
        self::$SCHEMA_PASSWORD_REUSE_PREVENTION = $m[8];
        self::$SCHEMA_HARD_EXPIRY = $m[9];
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
        $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_SYMBOLS, $this->requireSymbols, 0);
        $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_NUMBERS, $this->requireNumbers, 1);
        $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_UPPERCASE_CHARACTERS, $this->requireUppercaseCharacters, 2);
        $serializer->serializeBoolean(self::$SCHEMA_REQUIRE_LOWERCASE_CHARACTERS, $this->requireLowercaseCharacters, 3);
        $serializer->serializeBoolean(self::$SCHEMA_ALLOW_USERS_TO_CHANGE_PASSWORD, $this->allowUsersToChangePassword, 4);
        $serializer->serializeBoolean(self::$SCHEMA_EXPIRE_PASSWORDS, $this->expirePasswords, 5);
        if (isset($this->minimumPasswordLength)) {
            $serializer->serializeInteger(self::$SCHEMA_MINIMUM_PASSWORD_LENGTH, $this->minimumPasswordLength, 6);
        }
        if (isset($this->maxPasswordAge)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_PASSWORD_AGE, $this->maxPasswordAge, 7);
        }
        if (isset($this->passwordReusePrevention)) {
            $serializer->serializeInteger(self::$SCHEMA_PASSWORD_REUSE_PREVENTION, $this->passwordReusePrevention, 8);
        }
        if (isset($this->hardExpiry)) {
            $serializer->serializeBoolean(self::$SCHEMA_HARD_EXPIRY, $this->hardExpiry, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->requireSymbols,
            1 => $this->requireNumbers,
            2 => $this->requireUppercaseCharacters,
            3 => $this->requireLowercaseCharacters,
            4 => $this->allowUsersToChangePassword,
            5 => $this->expirePasswords,
            6 => $this->minimumPasswordLength,
            7 => $this->maxPasswordAge,
            8 => $this->passwordReusePrevention,
            9 => $this->hardExpiry,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->requireSymbols,
            $this->requireNumbers,
            $this->requireUppercaseCharacters,
            $this->requireLowercaseCharacters,
            $this->allowUsersToChangePassword,
            $this->expirePasswords,
            $this->minimumPasswordLength,
            $this->maxPasswordAge,
            $this->passwordReusePrevention,
            $this->hardExpiry
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
