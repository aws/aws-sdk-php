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
 * Contains information about an IAM group, including all of the group's policies. This data type is used as a response
 * element in the GetAccountAuthorizationDetails operation.
 */
final class GroupDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GroupDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_GROUP_POLICY_LIST;
    private static Schema $SCHEMA_ATTACHED_MANAGED_POLICIES;

    /**
     * @param ?string $path The path to the group. For more information about paths, see IAM identifiers in the IAM User
     *        Guide.
     * @param ?string $groupName The friendly name that identifies the group.
     * @param ?string $groupId The stable and unique string identifying the group. For more information about IDs, see IAM
     *        identifiers in the IAM User Guide.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the group was created.
     * @param list<\Aws\Services\Iam\Shape\PolicyDetail>|null $groupPolicyList
     * @param list<\Aws\Services\Iam\Shape\AttachedPolicy>|null $attachedManagedPolicies
     */
    public function __construct(
        public readonly ?string $path = null,
        public readonly ?string $groupName = null,
        public readonly ?string $groupId = null,
        public readonly ?string $arn = null,
        public readonly ?float $createDate = null,
        public readonly ?array $groupPolicyList = null,
        public readonly ?array $attachedManagedPolicies = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::groupDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PATH = $m[0];
        self::$SCHEMA_GROUP_NAME = $m[1];
        self::$SCHEMA_GROUP_ID = $m[2];
        self::$SCHEMA_ARN = $m[3];
        self::$SCHEMA_CREATE_DATE = $m[4];
        self::$SCHEMA_GROUP_POLICY_LIST = $m[5];
        self::$SCHEMA_ATTACHED_MANAGED_POLICIES = $m[6];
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
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 1);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 2);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 3);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 4);
        }
        if (isset($this->groupPolicyList)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_POLICY_LIST, $this->groupPolicyList, 5);
        }
        if (isset($this->attachedManagedPolicies)) {
            $serializer->serializeList(self::$SCHEMA_ATTACHED_MANAGED_POLICIES, $this->attachedManagedPolicies, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->path,
            1 => $this->groupName,
            2 => $this->groupId,
            3 => $this->arn,
            4 => $this->createDate,
            5 => $this->groupPolicyList,
            6 => $this->attachedManagedPolicies,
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
            $this->groupName,
            $this->groupId,
            $this->arn,
            $this->createDate,
            $this->groupPolicyList,
            $this->attachedManagedPolicies
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
