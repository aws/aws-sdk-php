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
 * Describes a permission for a network interface.
 */
final class NetworkInterfacePermission implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInterfacePermission';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_PERMISSION_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_AWS_ACCOUNT_ID;
    private static Schema $SCHEMA_AWS_SERVICE;
    private static Schema $SCHEMA_PERMISSION;
    private static Schema $SCHEMA_PERMISSION_STATE;

    public readonly ?InterfacePermissionType $permission;

    /**
     * @param ?string $networkInterfacePermissionId The ID of the network interface permission.
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?string $awsAccountId The Amazon Web Services account ID.
     * @param ?string $awsService The Amazon Web Services service.
     * @param ?InterfacePermissionType $permission The type of permission.
     * @param ?NetworkInterfacePermissionState $permissionState Information about the state of the permission.
     */
    public function __construct(
        public readonly ?string $networkInterfacePermissionId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $awsAccountId = null,
        public readonly ?string $awsService = null,
        InterfacePermissionType|string|null $permission = null,
        public readonly ?NetworkInterfacePermissionState $permissionState = null
    ) {
        $this->permission = $permission === null || $permission instanceof InterfacePermissionType ? $permission : InterfacePermissionType::fromValue($permission);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkInterfacePermission();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_PERMISSION_ID = $m[0];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[1];
        self::$SCHEMA_AWS_ACCOUNT_ID = $m[2];
        self::$SCHEMA_AWS_SERVICE = $m[3];
        self::$SCHEMA_PERMISSION = $m[4];
        self::$SCHEMA_PERMISSION_STATE = $m[5];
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
        if (isset($this->networkInterfacePermissionId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_PERMISSION_ID, $this->networkInterfacePermissionId, 0);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 1);
        }
        if (isset($this->awsAccountId)) {
            $serializer->serializeString(self::$SCHEMA_AWS_ACCOUNT_ID, $this->awsAccountId, 2);
        }
        if (isset($this->awsService)) {
            $serializer->serializeString(self::$SCHEMA_AWS_SERVICE, $this->awsService, 3);
        }
        if (isset($this->permission)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSION, $this->permission->value, 4);
        }
        if (isset($this->permissionState)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSION_STATE, $this->permissionState, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfacePermissionId,
            1 => $this->networkInterfaceId,
            2 => $this->awsAccountId,
            3 => $this->awsService,
            4 => $this->permission,
            5 => $this->permissionState,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInterfacePermissionId,
            $this->networkInterfaceId,
            $this->awsAccountId,
            $this->awsService,
            $this->permission,
            $this->permissionState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
