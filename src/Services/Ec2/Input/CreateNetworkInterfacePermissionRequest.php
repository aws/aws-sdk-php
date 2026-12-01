<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InterfacePermissionType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for CreateNetworkInterfacePermission.
 */
final class CreateNetworkInterfacePermissionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateNetworkInterfacePermissionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_PERMISSION;
    private static Schema $SCHEMA_AWS_ACCOUNT_ID;
    private static Schema $SCHEMA_AWS_SERVICE;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?InterfacePermissionType $permission;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?InterfacePermissionType $permission The type of permission to grant.
     * @param ?string $awsAccountId The Amazon Web Services account ID.
     * @param ?string $awsService The Amazon Web Services service. Currently not supported.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        InterfacePermissionType|string|null $permission = null,
        public readonly ?string $awsAccountId = null,
        public readonly ?string $awsService = null,
        public readonly ?bool $dryRun = null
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
        $s = Schemas::createNetworkInterfacePermissionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_PERMISSION = $m[1];
        self::$SCHEMA_AWS_ACCOUNT_ID = $m[2];
        self::$SCHEMA_AWS_SERVICE = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 0);
        }
        if (isset($this->permission)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSION, $this->permission->value, 1);
        }
        if (isset($this->awsAccountId)) {
            $serializer->serializeString(self::$SCHEMA_AWS_ACCOUNT_ID, $this->awsAccountId, 2);
        }
        if (isset($this->awsService)) {
            $serializer->serializeString(self::$SCHEMA_AWS_SERVICE, $this->awsService, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->permission,
            2 => $this->awsAccountId,
            3 => $this->awsService,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInterfaceId,
            $this->permission,
            $this->awsAccountId,
            $this->awsService,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
