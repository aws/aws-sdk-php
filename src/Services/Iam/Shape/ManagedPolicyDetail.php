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
 * Contains information about a managed policy, including the policy's ARN, versions, and the number of principal
 * entities (users, groups, and roles) that the policy is attached to. This data type is used as a response element in
 * the GetAccountAuthorizationDetails operation. For more information about managed policies, see Managed policies and
 * inline policies in the IAM User Guide.
 */
final class ManagedPolicyDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ManagedPolicyDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IS_ATTACHABLE;
    private static Schema $SCHEMA_POLICY_NAME;
    private static Schema $SCHEMA_POLICY_ID;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_DEFAULT_VERSION_ID;
    private static Schema $SCHEMA_ATTACHMENT_COUNT;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY_USAGE_COUNT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_UPDATE_DATE;
    private static Schema $SCHEMA_POLICY_VERSION_LIST;

    public readonly bool $isAttachable;

    /**
     * @param ?bool $isAttachable Specifies whether the policy can be attached to an IAM user, group, or role.
     * @param ?string $policyName The friendly name (not ARN) identifying the policy.
     * @param ?string $policyId The stable and unique string identifying the policy. For more information about IDs, see IAM
     *        identifiers in the IAM User Guide.
     * @param ?string $path The path to the policy. For more information about paths, see IAM identifiers in the IAM User
     *        Guide.
     * @param ?string $defaultVersionId The identifier for the version of the policy that is set as the default (operative)
     *        version. For more information about policy versions, see Versioning for managed policies in the IAM User
     * Guide.
     * @param ?int $attachmentCount The number of principal entities (users, groups, and roles) that the policy is attached
     *        to.
     * @param ?int $permissionsBoundaryUsageCount The number of entities (users and roles) for which the policy is used as
     *        the permissions boundary. For more information about permissions boundaries, see Permissions boundaries for
     * IAM
     *        identities in the IAM User Guide.
     * @param ?string $description A friendly description of the policy.
     * @param ?float $createDate The date and time, in ISO 8601 date-time format, when the policy was created.
     * @param ?float $updateDate The date and time, in ISO 8601 date-time format, when the policy was last updated. When a
     *        policy has only one version, this field contains the date and time when the policy was created. When a policy
     * has
     *        more than one version, this field contains the date and time when the most recent policy version was created.
     * @param list<\Aws\Services\Iam\Shape\PolicyVersion>|null $policyVersionList
     */
    public function __construct(
        ?bool $isAttachable = null,
        public readonly ?string $policyName = null,
        public readonly ?string $policyId = null,
        public readonly ?string $arn = null,
        public readonly ?string $path = null,
        public readonly ?string $defaultVersionId = null,
        public readonly ?int $attachmentCount = null,
        public readonly ?int $permissionsBoundaryUsageCount = null,
        public readonly ?string $description = null,
        public readonly ?float $createDate = null,
        public readonly ?float $updateDate = null,
        public readonly ?array $policyVersionList = null
    ) {
        $this->isAttachable = $isAttachable ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::managedPolicyDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IS_ATTACHABLE = $m[0];
        self::$SCHEMA_POLICY_NAME = $m[1];
        self::$SCHEMA_POLICY_ID = $m[2];
        self::$SCHEMA_ARN = $m[3];
        self::$SCHEMA_PATH = $m[4];
        self::$SCHEMA_DEFAULT_VERSION_ID = $m[5];
        self::$SCHEMA_ATTACHMENT_COUNT = $m[6];
        self::$SCHEMA_PERMISSIONS_BOUNDARY_USAGE_COUNT = $m[7];
        self::$SCHEMA_DESCRIPTION = $m[8];
        self::$SCHEMA_CREATE_DATE = $m[9];
        self::$SCHEMA_UPDATE_DATE = $m[10];
        self::$SCHEMA_POLICY_VERSION_LIST = $m[11];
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
        $serializer->serializeBoolean(self::$SCHEMA_IS_ATTACHABLE, $this->isAttachable, 0);
        if (isset($this->policyName)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_NAME, $this->policyName, 1);
        }
        if (isset($this->policyId)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_ID, $this->policyId, 2);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 3);
        }
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 4);
        }
        if (isset($this->defaultVersionId)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_VERSION_ID, $this->defaultVersionId, 5);
        }
        if (isset($this->attachmentCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ATTACHMENT_COUNT, $this->attachmentCount, 6);
        }
        if (isset($this->permissionsBoundaryUsageCount)) {
            $serializer->serializeInteger(self::$SCHEMA_PERMISSIONS_BOUNDARY_USAGE_COUNT, $this->permissionsBoundaryUsageCount, 7);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 8);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 9);
        }
        if (isset($this->updateDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATE_DATE, $this->updateDate, 10);
        }
        if (isset($this->policyVersionList)) {
            $serializer->serializeList(self::$SCHEMA_POLICY_VERSION_LIST, $this->policyVersionList, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->isAttachable,
            1 => $this->policyName,
            2 => $this->policyId,
            3 => $this->arn,
            4 => $this->path,
            5 => $this->defaultVersionId,
            6 => $this->attachmentCount,
            7 => $this->permissionsBoundaryUsageCount,
            8 => $this->description,
            9 => $this->createDate,
            10 => $this->updateDate,
            11 => $this->policyVersionList,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->isAttachable,
            $this->policyName,
            $this->policyId,
            $this->arn,
            $this->path,
            $this->defaultVersionId,
            $this->attachmentCount,
            $this->permissionsBoundaryUsageCount,
            $this->description,
            $this->createDate,
            $this->updateDate,
            $this->policyVersionList
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
