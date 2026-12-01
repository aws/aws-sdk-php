<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes the launch specification for VM import.
 */
final class ImportInstanceLaunchSpecification implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImportInstanceLaunchSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARCHITECTURE;
    private static Schema $SCHEMA_GROUP_NAMES;
    private static Schema $SCHEMA_GROUP_IDS;
    private static Schema $SCHEMA_ADDITIONAL_INFO;
    private static Schema $SCHEMA_USER_DATA;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_PLACEMENT;
    private static Schema $SCHEMA_MONITORING;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;

    public readonly ?ArchitectureValues $architecture;
    public readonly ?InstanceType $instanceType;
    public readonly ?ShutdownBehavior $instanceInitiatedShutdownBehavior;

    /**
     * @param ?ArchitectureValues $architecture The architecture of the instance.
     * @param list<string>|null $groupNames
     * @param list<string>|null $groupIds
     * @param ?string $additionalInfo Reserved.
     * @param ?UserData $userData The Base64-encoded user data to make available to the instance.
     * @param ?InstanceType $instanceType The instance type. For more information about the instance types that you can
     *        import, see Instance Types in the VM Import/Export User Guide.
     * @param ?Placement $placement The placement information for the instance.
     * @param ?bool $monitoring Indicates whether monitoring is enabled.
     * @param ?string $subnetId [EC2-VPC] The ID of the subnet in which to launch the instance.
     * @param ?ShutdownBehavior $instanceInitiatedShutdownBehavior Indicates whether an instance stops or terminates when
     *        you initiate shutdown from the instance (using the operating system command for system shutdown).
     * @param ?string $privateIpAddress [EC2-VPC] An available IP address from the IP address range of the subnet.
     */
    public function __construct(
        ArchitectureValues|string|null $architecture = null,
        public readonly ?array $groupNames = null,
        public readonly ?array $groupIds = null,
        public readonly ?string $additionalInfo = null,
        /** @sensitive */
        public readonly ?UserData $userData = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?Placement $placement = null,
        public readonly ?bool $monitoring = null,
        public readonly ?string $subnetId = null,
        ShutdownBehavior|string|null $instanceInitiatedShutdownBehavior = null,
        public readonly ?string $privateIpAddress = null
    ) {
        $this->architecture = $architecture === null || $architecture instanceof ArchitectureValues ? $architecture : ArchitectureValues::fromValue($architecture);
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->instanceInitiatedShutdownBehavior = $instanceInitiatedShutdownBehavior === null || $instanceInitiatedShutdownBehavior instanceof ShutdownBehavior ? $instanceInitiatedShutdownBehavior : ShutdownBehavior::fromValue($instanceInitiatedShutdownBehavior);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::importInstanceLaunchSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARCHITECTURE = $m[0];
        self::$SCHEMA_GROUP_NAMES = $m[1];
        self::$SCHEMA_GROUP_IDS = $m[2];
        self::$SCHEMA_ADDITIONAL_INFO = $m[3];
        self::$SCHEMA_USER_DATA = $m[4];
        self::$SCHEMA_INSTANCE_TYPE = $m[5];
        self::$SCHEMA_PLACEMENT = $m[6];
        self::$SCHEMA_MONITORING = $m[7];
        self::$SCHEMA_SUBNET_ID = $m[8];
        self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR = $m[9];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[10];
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
        if (isset($this->architecture)) {
            $serializer->serializeString(self::$SCHEMA_ARCHITECTURE, $this->architecture->value, 0);
        }
        if (isset($this->groupNames)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_NAMES, $this->groupNames, 1);
        }
        if (isset($this->groupIds)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_IDS, $this->groupIds, 2);
        }
        if (isset($this->additionalInfo)) {
            $serializer->serializeString(self::$SCHEMA_ADDITIONAL_INFO, $this->additionalInfo, 3);
        }
        if (isset($this->userData)) {
            $serializer->serializeStruct(self::$SCHEMA_USER_DATA, $this->userData, 4);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 5);
        }
        if (isset($this->placement)) {
            $serializer->serializeStruct(self::$SCHEMA_PLACEMENT, $this->placement, 6);
        }
        if (isset($this->monitoring)) {
            $serializer->serializeBoolean(self::$SCHEMA_MONITORING, $this->monitoring, 7);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 8);
        }
        if (isset($this->instanceInitiatedShutdownBehavior)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_INITIATED_SHUTDOWN_BEHAVIOR, $this->instanceInitiatedShutdownBehavior->value, 9);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->architecture,
            1 => $this->groupNames,
            2 => $this->groupIds,
            3 => $this->additionalInfo,
            4 => $this->userData,
            5 => $this->instanceType,
            6 => $this->placement,
            7 => $this->monitoring,
            8 => $this->subnetId,
            9 => $this->instanceInitiatedShutdownBehavior,
            10 => $this->privateIpAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->architecture,
            $this->groupNames,
            $this->groupIds,
            $this->additionalInfo,
            $this->userData,
            $this->instanceType,
            $this->placement,
            $this->monitoring,
            $this->subnetId,
            $this->instanceInitiatedShutdownBehavior,
            $this->privateIpAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
