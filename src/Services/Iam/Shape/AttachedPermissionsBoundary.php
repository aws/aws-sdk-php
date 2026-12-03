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
 * Contains information about an attached permissions boundary. An attached permissions boundary is a managed policy
 * that has been attached to a user or role to set the permissions boundary. For more information about permissions
 * boundaries, see Permissions boundaries for IAM identities in the IAM User Guide.
 */
final class AttachedPermissionsBoundary implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#AttachedPermissionsBoundary';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY_TYPE;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY_ARN;

    public readonly ?PermissionsBoundaryAttachmentType $permissionsBoundaryType;

    /**
     * @param ?PermissionsBoundaryAttachmentType $permissionsBoundaryType The permissions boundary usage type that indicates
     *        what type of IAM resource is used as the permissions boundary for an entity. This data type can only have a
     * value of
     *        Policy.
     * @param ?string $permissionsBoundaryArn The ARN of the policy used to set the permissions boundary for the user or
     *        role.
     */
    public function __construct(
        PermissionsBoundaryAttachmentType|string|null $permissionsBoundaryType = null,
        public readonly ?string $permissionsBoundaryArn = null
    ) {
        $this->permissionsBoundaryType = $permissionsBoundaryType === null || $permissionsBoundaryType instanceof PermissionsBoundaryAttachmentType ? $permissionsBoundaryType : PermissionsBoundaryAttachmentType::fromValue($permissionsBoundaryType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::attachedPermissionsBoundary();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PERMISSIONS_BOUNDARY_TYPE = $m[0];
        self::$SCHEMA_PERMISSIONS_BOUNDARY_ARN = $m[1];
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
        if (isset($this->permissionsBoundaryType)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSIONS_BOUNDARY_TYPE, $this->permissionsBoundaryType->value, 0);
        }
        if (isset($this->permissionsBoundaryArn)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSIONS_BOUNDARY_ARN, $this->permissionsBoundaryArn, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->permissionsBoundaryType,
            1 => $this->permissionsBoundaryArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->permissionsBoundaryType,
            $this->permissionsBoundaryArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
