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

final class PutUserPermissionsBoundaryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#PutUserPermissionsBoundaryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY;

    /**
     * @param ?string $userName The name (friendly name, not ARN) of the IAM user for which you want to set the permissions
     *        boundary.
     * @param ?string $permissionsBoundary The ARN of the managed policy that is used to set the permissions boundary for
     *        the user. A permissions boundary policy defines the maximum permissions that identity-based policies can grant
     * to an
     *        entity, but does not grant permissions. Permissions boundaries do not define the maximum permissions that a
     *        resource-based policy can grant to an entity. To learn more, see Permissions boundaries for IAM entities in
     * the IAM
     *        User Guide. For more information about policy types, see Policy types in the IAM User Guide.
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?string $permissionsBoundary = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putUserPermissionsBoundaryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_PERMISSIONS_BOUNDARY = $m[1];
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
        if (isset($this->permissionsBoundary)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSIONS_BOUNDARY, $this->permissionsBoundary, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->permissionsBoundary,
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
            $this->permissionsBoundary
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
