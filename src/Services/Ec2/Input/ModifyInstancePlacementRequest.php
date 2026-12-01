<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\Affinity;
use Aws\Services\Ec2\Shape\HostTenancy;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyInstancePlacementRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyInstancePlacementRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_PARTITION_NUMBER;
    private static Schema $SCHEMA_HOST_RESOURCE_GROUP_ARN;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_AFFINITY;
    private static Schema $SCHEMA_HOST_ID;

    public readonly ?HostTenancy $tenancy;
    public readonly ?Affinity $affinity;

    /**
     * @param ?string $instanceId The ID of the instance that you are modifying.
     * @param ?string $groupName The name of the placement group in which to place the instance. For spread placement
     *        groups, the instance must have a tenancy of default. For cluster and partition placement groups, the instance
     * must
     *        have a tenancy of default or dedicated. To remove an instance from a placement group, specify an empty string
     * ("").
     * @param ?int $partitionNumber The number of the partition in which to place the instance. Valid only if the placement
     *        group strategy is set to partition.
     * @param ?string $hostResourceGroupArn The ARN of the host resource group in which to place the instance. The instance
     *        must have a tenancy of host to specify this parameter.
     * @param ?string $groupId The Group Id of a placement group. You must specify the Placement Group Group Id to launch an
     *        instance in a shared placement group.
     * @param ?HostTenancy $tenancy The tenancy for the instance. For T3 instances, you must launch the instance on a
     *        Dedicated Host to use a tenancy of host. You can't change the tenancy from host to dedicated or default.
     * Attempting
     *        to make one of these unsupported tenancy changes results in an InvalidRequest error code.
     * @param ?Affinity $affinity The affinity setting for the instance. For more information, see Host affinity in the
     *        Amazon EC2 User Guide.
     * @param ?string $hostId The ID of the Dedicated Host with which to associate the instance.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?string $groupName = null,
        public readonly ?int $partitionNumber = null,
        public readonly ?string $hostResourceGroupArn = null,
        public readonly ?string $groupId = null,
        HostTenancy|string|null $tenancy = null,
        Affinity|string|null $affinity = null,
        public readonly ?string $hostId = null
    ) {
        $this->tenancy = $tenancy === null || $tenancy instanceof HostTenancy ? $tenancy : HostTenancy::fromValue($tenancy);
        $this->affinity = $affinity === null || $affinity instanceof Affinity ? $affinity : Affinity::fromValue($affinity);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyInstancePlacementRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_GROUP_NAME = $m[1];
        self::$SCHEMA_PARTITION_NUMBER = $m[2];
        self::$SCHEMA_HOST_RESOURCE_GROUP_ARN = $m[3];
        self::$SCHEMA_GROUP_ID = $m[4];
        self::$SCHEMA_TENANCY = $m[5];
        self::$SCHEMA_AFFINITY = $m[6];
        self::$SCHEMA_HOST_ID = $m[7];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 1);
        }
        if (isset($this->partitionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_PARTITION_NUMBER, $this->partitionNumber, 2);
        }
        if (isset($this->hostResourceGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_HOST_RESOURCE_GROUP_ARN, $this->hostResourceGroupArn, 3);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 4);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 5);
        }
        if (isset($this->affinity)) {
            $serializer->serializeString(self::$SCHEMA_AFFINITY, $this->affinity->value, 6);
        }
        if (isset($this->hostId)) {
            $serializer->serializeString(self::$SCHEMA_HOST_ID, $this->hostId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->groupName,
            2 => $this->partitionNumber,
            3 => $this->hostResourceGroupArn,
            4 => $this->groupId,
            5 => $this->tenancy,
            6 => $this->affinity,
            7 => $this->hostId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->groupName,
            $this->partitionNumber,
            $this->hostResourceGroupArn,
            $this->groupId,
            $this->tenancy,
            $this->affinity,
            $this->hostId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
