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
 * Contains information about an IAM user entity. This data type is used as a response element in the following
 * operations: CreateUser GetUser ListUsers
 */
final class User implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#User';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_USER_ID;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_PASSWORD_LAST_USED;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $path The path to the user. For more information about paths, see IAM identifiers in the IAM User
     *        Guide. The ARN of the policy used to set the permissions boundary for the user.
     * @param ?string $userName The friendly name identifying the user.
     * @param ?string $userId The stable and unique string identifying the user. For more information about IDs, see IAM
     *        identifiers in the IAM User Guide.
     * @param ?string $arn The Amazon Resource Name (ARN) that identifies the user. For more information about ARNs and how
     *        to use ARNs in policies, see IAM Identifiers in the IAM User Guide.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the user was created.
     * @param ?float $passwordLastUsed The date and time, in ISO 8601 date-time format, when the user's password was last
     *        used to sign in to an Amazon Web Services website. For a list of Amazon Web Services websites that capture a
     * user's
     *        last sign-in time, see the Credential reports topic in the IAM User Guide. If a password is used more than
     * once in a
     *        five-minute span, only the first use is returned in this field. If the field is null (no value), then it
     * indicates
     *        that they never signed in with a password. This can be because: The user never had a password. A password
     * exists but
     *        has not been used since IAM started tracking this information on October 20, 2014. A null value does not mean
     * that
     *        the user never had a password. Also, if the user does not currently have a password but had one in the past,
     * then
     *        this field contains the date and time the most recent password was used. This value is returned only in the
     * GetUser
     *        and ListUsers operations.
     * @param ?AttachedPermissionsBoundary $permissionsBoundary For more information about permissions boundaries, see
     *        Permissions boundaries for IAM identities in the IAM User Guide.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $path = null,
        public readonly ?string $userName = null,
        public readonly ?string $userId = null,
        public readonly ?string $arn = null,
        public readonly ?float $createDate = null,
        public readonly ?float $passwordLastUsed = null,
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
        $s = Schemas::user();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PATH = $m[0];
        self::$SCHEMA_USER_NAME = $m[1];
        self::$SCHEMA_USER_ID = $m[2];
        self::$SCHEMA_ARN = $m[3];
        self::$SCHEMA_CREATE_DATE = $m[4];
        self::$SCHEMA_PASSWORD_LAST_USED = $m[5];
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
        if (isset($this->passwordLastUsed)) {
            $serializer->serializeTimestamp(self::$SCHEMA_PASSWORD_LAST_USED, $this->passwordLastUsed, 5);
        }
        if (isset($this->permissionsBoundary)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSIONS_BOUNDARY, $this->permissionsBoundary, 6);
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
            0 => $this->path,
            1 => $this->userName,
            2 => $this->userId,
            3 => $this->arn,
            4 => $this->createDate,
            5 => $this->passwordLastUsed,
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
            $this->path,
            $this->userName,
            $this->userId,
            $this->arn,
            $this->createDate,
            $this->passwordLastUsed,
            $this->permissionsBoundary,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
