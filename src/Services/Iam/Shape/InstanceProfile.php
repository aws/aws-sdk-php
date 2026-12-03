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
 * Contains information about an instance profile. This data type is used as a response element in the following
 * operations: CreateInstanceProfile GetInstanceProfile ListInstanceProfiles ListInstanceProfilesForRole
 */
final class InstanceProfile implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#InstanceProfile';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_INSTANCE_PROFILE_NAME;
    private static Schema $SCHEMA_INSTANCE_PROFILE_ID;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_ROLES;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $path The path to the instance profile. For more information about paths, see IAM identifiers in the
     *        IAM User Guide.
     * @param ?string $instanceProfileName The name identifying the instance profile.
     * @param ?string $instanceProfileId The stable and unique string identifying the instance profile. For more information
     *        about IDs, see IAM identifiers in the IAM User Guide.
     * @param ?string $arn The Amazon Resource Name (ARN) specifying the instance profile. For more information about ARNs
     *        and how to use them in policies, see IAM identifiers in the IAM User Guide.
     * @param ?float $createDate The date when the instance profile was created.
     * @param list<\Aws\Services\Iam\Shape\Role>|null $roles
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $path = null,
        public readonly ?string $instanceProfileName = null,
        public readonly ?string $instanceProfileId = null,
        public readonly ?string $arn = null,
        public readonly ?float $createDate = null,
        public readonly ?array $roles = null,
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
        $s = Schemas::instanceProfile();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PATH = $m[0];
        self::$SCHEMA_INSTANCE_PROFILE_NAME = $m[1];
        self::$SCHEMA_INSTANCE_PROFILE_ID = $m[2];
        self::$SCHEMA_ARN = $m[3];
        self::$SCHEMA_CREATE_DATE = $m[4];
        self::$SCHEMA_ROLES = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->instanceProfileName)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_PROFILE_NAME, $this->instanceProfileName, 1);
        }
        if (isset($this->instanceProfileId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_PROFILE_ID, $this->instanceProfileId, 2);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 3);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 4);
        }
        if (isset($this->roles)) {
            $serializer->serializeList(self::$SCHEMA_ROLES, $this->roles, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->path,
            1 => $this->instanceProfileName,
            2 => $this->instanceProfileId,
            3 => $this->arn,
            4 => $this->createDate,
            5 => $this->roles,
            6 => $this->tags,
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
            $this->instanceProfileName,
            $this->instanceProfileId,
            $this->arn,
            $this->createDate,
            $this->roles,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
