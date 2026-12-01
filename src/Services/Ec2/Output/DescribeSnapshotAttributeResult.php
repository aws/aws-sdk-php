<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DescribeSnapshotAttributeResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeSnapshotAttributeResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PRODUCT_CODES;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_CREATE_VOLUME_PERMISSIONS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\ProductCode>|null $productCodes
     * @param ?string $snapshotId The ID of the EBS snapshot.
     * @param list<\Aws\Services\Ec2\Shape\CreateVolumePermission>|null $createVolumePermissions
     */
    public function __construct(
        public readonly ?array $productCodes = null,
        public readonly ?string $snapshotId = null,
        public readonly ?array $createVolumePermissions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeSnapshotAttributeResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PRODUCT_CODES = $m[0];
        self::$SCHEMA_SNAPSHOT_ID = $m[1];
        self::$SCHEMA_CREATE_VOLUME_PERMISSIONS = $m[2];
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
        if (isset($this->productCodes)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_CODES, $this->productCodes, 0);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 1);
        }
        if (isset($this->createVolumePermissions)) {
            $serializer->serializeList(self::$SCHEMA_CREATE_VOLUME_PERMISSIONS, $this->createVolumePermissions, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->productCodes,
            1 => $this->snapshotId,
            2 => $this->createVolumePermissions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->productCodes,
            $this->snapshotId,
            $this->createVolumePermissions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
