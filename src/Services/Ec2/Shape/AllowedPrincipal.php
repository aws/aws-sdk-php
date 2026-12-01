<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a principal.
 */
final class AllowedPrincipal implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AllowedPrincipal';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PRINCIPAL_TYPE;
    private static Schema $SCHEMA_PRINCIPAL;
    private static Schema $SCHEMA_SERVICE_PERMISSION_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SERVICE_ID;
    private static Schema $SCHEMA_PERMISSION_TYPE;

    public readonly ?PrincipalType $principalType;
    public readonly ?PermissionType $permissionType;

    /**
     * @param ?PrincipalType $principalType The type of principal.
     * @param ?string $principal The Amazon Resource Name (ARN) of the principal.
     * @param ?string $servicePermissionId The ID of the service permission.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $serviceId The ID of the service.
     * @param ?PermissionType $permissionType The type of permission granted to the principal.
     */
    public function __construct(
        PrincipalType|string|null $principalType = null,
        public readonly ?string $principal = null,
        public readonly ?string $servicePermissionId = null,
        public readonly ?array $tags = null,
        public readonly ?string $serviceId = null,
        PermissionType|string|null $permissionType = null
    ) {
        $this->principalType = $principalType === null || $principalType instanceof PrincipalType ? $principalType : PrincipalType::fromValue($principalType);
        $this->permissionType = $permissionType === null || $permissionType instanceof PermissionType ? $permissionType : PermissionType::fromValue($permissionType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::allowedPrincipal();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PRINCIPAL_TYPE = $m[0];
        self::$SCHEMA_PRINCIPAL = $m[1];
        self::$SCHEMA_SERVICE_PERMISSION_ID = $m[2];
        self::$SCHEMA_TAGS = $m[3];
        self::$SCHEMA_SERVICE_ID = $m[4];
        self::$SCHEMA_PERMISSION_TYPE = $m[5];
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
        if (isset($this->principalType)) {
            $serializer->serializeString(self::$SCHEMA_PRINCIPAL_TYPE, $this->principalType->value, 0);
        }
        if (isset($this->principal)) {
            $serializer->serializeString(self::$SCHEMA_PRINCIPAL, $this->principal, 1);
        }
        if (isset($this->servicePermissionId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_PERMISSION_ID, $this->servicePermissionId, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
        if (isset($this->serviceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_ID, $this->serviceId, 4);
        }
        if (isset($this->permissionType)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSION_TYPE, $this->permissionType->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->principalType,
            1 => $this->principal,
            2 => $this->servicePermissionId,
            3 => $this->tags,
            4 => $this->serviceId,
            5 => $this->permissionType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->principalType,
            $this->principal,
            $this->servicePermissionId,
            $this->tags,
            $this->serviceId,
            $this->permissionType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
