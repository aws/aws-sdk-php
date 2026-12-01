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
 * Describes a launch permission.
 */
final class LaunchPermission implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchPermission';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ORGANIZATION_ARN;
    private static Schema $SCHEMA_ORGANIZATIONAL_UNIT_ARN;
    private static Schema $SCHEMA_USER_ID;
    private static Schema $SCHEMA_GROUP;

    public readonly ?PermissionGroup $group;

    /**
     * @param ?string $organizationArn The Amazon Resource Name (ARN) of an organization.
     * @param ?string $organizationalUnitArn The Amazon Resource Name (ARN) of an organizational unit (OU).
     * @param ?string $userId The Amazon Web Services account ID. Constraints: Up to 10 000 account IDs can be specified in
     *        a single request.
     * @param ?PermissionGroup $group The name of the group.
     */
    public function __construct(
        public readonly ?string $organizationArn = null,
        public readonly ?string $organizationalUnitArn = null,
        public readonly ?string $userId = null,
        PermissionGroup|string|null $group = null
    ) {
        $this->group = $group === null || $group instanceof PermissionGroup ? $group : PermissionGroup::fromValue($group);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchPermission();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ORGANIZATION_ARN = $m[0];
        self::$SCHEMA_ORGANIZATIONAL_UNIT_ARN = $m[1];
        self::$SCHEMA_USER_ID = $m[2];
        self::$SCHEMA_GROUP = $m[3];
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
        if (isset($this->organizationArn)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATION_ARN, $this->organizationArn, 0);
        }
        if (isset($this->organizationalUnitArn)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATIONAL_UNIT_ARN, $this->organizationalUnitArn, 1);
        }
        if (isset($this->userId)) {
            $serializer->serializeString(self::$SCHEMA_USER_ID, $this->userId, 2);
        }
        if (isset($this->group)) {
            $serializer->serializeString(self::$SCHEMA_GROUP, $this->group->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->organizationArn,
            1 => $this->organizationalUnitArn,
            2 => $this->userId,
            3 => $this->group,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->organizationArn,
            $this->organizationalUnitArn,
            $this->userId,
            $this->group
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
