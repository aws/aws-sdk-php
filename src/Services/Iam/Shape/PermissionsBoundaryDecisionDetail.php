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
 * Contains information about the effect that a permissions boundary has on a policy simulation when the boundary is
 * applied to an IAM entity.
 */
final class PermissionsBoundaryDecisionDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#PermissionsBoundaryDecisionDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOWED_BY_PERMISSIONS_BOUNDARY;

    public readonly bool $allowedByPermissionsBoundary;

    /**
     * @param ?bool $allowedByPermissionsBoundary Specifies whether an action is allowed by a permissions boundary that is
     *        applied to an IAM entity (user or role). A value of true means that the permissions boundary does not deny the
     *        action. This means that the policy includes an Allow statement that matches the request. In this case, if an
     *        identity-based policy also allows the action, the request is allowed. A value of false means that either the
     *        requested action is not allowed (implicitly denied) or that the action is explicitly denied by the permissions
     *        boundary. In both of these cases, the action is not allowed, regardless of the identity-based policy.
     */
    public function __construct(
        ?bool $allowedByPermissionsBoundary = null
    ) {
        $this->allowedByPermissionsBoundary = $allowedByPermissionsBoundary ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::permissionsBoundaryDecisionDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOWED_BY_PERMISSIONS_BOUNDARY = $m[0];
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
        $serializer->serializeBoolean(self::$SCHEMA_ALLOWED_BY_PERMISSIONS_BOUNDARY, $this->allowedByPermissionsBoundary, 0);
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allowedByPermissionsBoundary,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allowedByPermissionsBoundary
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
