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
 * Contains the user name and password create date for a user. This data type is used as a response element in the
 * CreateLoginProfile and GetLoginProfile operations.
 */
final class LoginProfile implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#LoginProfile';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_PASSWORD_RESET_REQUIRED;
    private static Schema $SCHEMA_MAX_SIGNIN_SESSION_DURATION;

    public readonly bool $passwordResetRequired;

    /**
     * @param ?string $userName The name of the user, which can be used for signing in to the Amazon Web Services Management
     *        Console.
     * @param ?float $createDate The date when the password for the user was created.
     * @param ?bool $passwordResetRequired Specifies whether the user is required to set a new password on next sign-in.
     * @param ?int $maxSigninSessionDuration The maximum duration (in seconds) of an Amazon Web Services Sign-In session
     *        that uses this login profile (the user name and password). This setting applies only to sessions created
     * through
     *        OAuth-based flows (signin:CreateOAuth2Token). It does not affect Amazon Web Services Management Console
     * browser
     *        sessions or traditional STS sessions. If no value is configured, the existing sign-in session behavior
     * applies.
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?float $createDate = null,
        ?bool $passwordResetRequired = null,
        public readonly ?int $maxSigninSessionDuration = null
    ) {
        $this->passwordResetRequired = $passwordResetRequired ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::loginProfile();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_CREATE_DATE = $m[1];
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
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 1);
        }
        $serializer->serializeBoolean(self::$SCHEMA_PASSWORD_RESET_REQUIRED, $this->passwordResetRequired, 2);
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
            1 => $this->createDate,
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
            $this->createDate,
            $this->passwordResetRequired,
            $this->maxSigninSessionDuration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
