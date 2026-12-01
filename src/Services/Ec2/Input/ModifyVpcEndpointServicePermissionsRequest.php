<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\PermissionType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpcEndpointServicePermissionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcEndpointServicePermissionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ADD_ALLOWED_PRINCIPALS;
    private static Schema $SCHEMA_REMOVE_ALLOWED_PRINCIPALS;
    private static Schema $SCHEMA_PERMISSION_TYPE;

    public readonly ?PermissionType $permissionType;

    /**
     * @param ?string $serviceId The ID of the service.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<string>|null $addAllowedPrincipals
     * @param list<string>|null $removeAllowedPrincipals
     * @param ?PermissionType $permissionType The type of permission to add or remove. The permission type applies to all
     *        principals in AddAllowedPrincipals and RemoveAllowedPrincipals. vpc-endpoint - Principals can create VPC
     * endpoints
     *        that connect to the endpoint service. transit-gateway-attachment - Principals can create transit gateway
     * attachments
     *        that connect to the endpoint service. This permission type is supported only for Gateway Load Balancer
     * endpoint
     *        services. You can grant it only to Amazon Web Services accounts (arn:aws:iam::account-id:root). You can't
     * grant it to
     *        users, IAM roles, organizations, organizational units, or all principals (*). Default: vpc-endpoint
     */
    public function __construct(
        public readonly ?string $serviceId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $addAllowedPrincipals = null,
        public readonly ?array $removeAllowedPrincipals = null,
        PermissionType|string|null $permissionType = null
    ) {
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
        $s = Schemas::modifyVpcEndpointServicePermissionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_ADD_ALLOWED_PRINCIPALS = $m[2];
        self::$SCHEMA_REMOVE_ALLOWED_PRINCIPALS = $m[3];
        self::$SCHEMA_PERMISSION_TYPE = $m[4];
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
        if (isset($this->serviceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_ID, $this->serviceId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->addAllowedPrincipals)) {
            $serializer->serializeList(self::$SCHEMA_ADD_ALLOWED_PRINCIPALS, $this->addAllowedPrincipals, 2);
        }
        if (isset($this->removeAllowedPrincipals)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_ALLOWED_PRINCIPALS, $this->removeAllowedPrincipals, 3);
        }
        if (isset($this->permissionType)) {
            $serializer->serializeString(self::$SCHEMA_PERMISSION_TYPE, $this->permissionType->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceId,
            1 => $this->dryRun,
            2 => $this->addAllowedPrincipals,
            3 => $this->removeAllowedPrincipals,
            4 => $this->permissionType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceId,
            $this->dryRun,
            $this->addAllowedPrincipals,
            $this->removeAllowedPrincipals,
            $this->permissionType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
