<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityManagerStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class UpdateCapacityManagerOrganizationsAccessResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UpdateCapacityManagerOrganizationsAccessResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_MANAGER_STATUS;
    private static Schema $SCHEMA_ORGANIZATIONS_ACCESS;

    public readonly ?CapacityManagerStatus $capacityManagerStatus;

    /**
     * @param ?CapacityManagerStatus $capacityManagerStatus The current status of Capacity Manager after the update
     *        operation.
     * @param ?bool $organizationsAccess The updated Organizations access setting indicating whether cross-account data
     *        aggregation is enabled.
     */
    public function __construct(
        CapacityManagerStatus|string|null $capacityManagerStatus = null,
        public readonly ?bool $organizationsAccess = null
    ) {
        $this->capacityManagerStatus = $capacityManagerStatus === null || $capacityManagerStatus instanceof CapacityManagerStatus ? $capacityManagerStatus : CapacityManagerStatus::fromValue($capacityManagerStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateCapacityManagerOrganizationsAccessResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_MANAGER_STATUS = $m[0];
        self::$SCHEMA_ORGANIZATIONS_ACCESS = $m[1];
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
        if (isset($this->capacityManagerStatus)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_MANAGER_STATUS, $this->capacityManagerStatus->value, 0);
        }
        if (isset($this->organizationsAccess)) {
            $serializer->serializeBoolean(self::$SCHEMA_ORGANIZATIONS_ACCESS, $this->organizationsAccess, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityManagerStatus,
            1 => $this->organizationsAccess,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityManagerStatus,
            $this->organizationsAccess
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
