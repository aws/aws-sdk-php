<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CreateVolumePermissionModifications;
use Aws\Services\Ec2\Shape\OperationType;
use Aws\Services\Ec2\Shape\SnapshotAttributeName;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifySnapshotAttributeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifySnapshotAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_ATTRIBUTE;
    private static Schema $SCHEMA_CREATE_VOLUME_PERMISSION;
    private static Schema $SCHEMA_GROUP_NAMES;
    private static Schema $SCHEMA_OPERATION_TYPE;
    private static Schema $SCHEMA_USER_IDS;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?SnapshotAttributeName $attribute;
    public readonly ?OperationType $operationType;

    /**
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?SnapshotAttributeName $attribute The snapshot attribute to modify. Only volume creation permissions can be
     *        modified.
     * @param ?CreateVolumePermissionModifications $createVolumePermission A JSON representation of the snapshot attribute
     *        modification.
     * @param list<string>|null $groupNames
     * @param ?OperationType $operationType The type of operation to perform to the attribute.
     * @param list<string>|null $userIds
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        SnapshotAttributeName|string|null $attribute = null,
        public readonly ?CreateVolumePermissionModifications $createVolumePermission = null,
        public readonly ?array $groupNames = null,
        OperationType|string|null $operationType = null,
        public readonly ?array $userIds = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->attribute = $attribute === null || $attribute instanceof SnapshotAttributeName ? $attribute : SnapshotAttributeName::fromValue($attribute);
        $this->operationType = $operationType === null || $operationType instanceof OperationType ? $operationType : OperationType::fromValue($operationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifySnapshotAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_ATTRIBUTE = $m[1];
        self::$SCHEMA_CREATE_VOLUME_PERMISSION = $m[2];
        self::$SCHEMA_GROUP_NAMES = $m[3];
        self::$SCHEMA_OPERATION_TYPE = $m[4];
        self::$SCHEMA_USER_IDS = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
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
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 0);
        }
        if (isset($this->attribute)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE, $this->attribute->value, 1);
        }
        if (isset($this->createVolumePermission)) {
            $serializer->serializeStruct(self::$SCHEMA_CREATE_VOLUME_PERMISSION, $this->createVolumePermission, 2);
        }
        if (isset($this->groupNames)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_NAMES, $this->groupNames, 3);
        }
        if (isset($this->operationType)) {
            $serializer->serializeString(self::$SCHEMA_OPERATION_TYPE, $this->operationType->value, 4);
        }
        if (isset($this->userIds)) {
            $serializer->serializeList(self::$SCHEMA_USER_IDS, $this->userIds, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->attribute,
            2 => $this->createVolumePermission,
            3 => $this->groupNames,
            4 => $this->operationType,
            5 => $this->userIds,
            6 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->snapshotId,
            $this->attribute,
            $this->createVolumePermission,
            $this->groupNames,
            $this->operationType,
            $this->userIds,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
