<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AutoPlacement;
use Aws\Services\Ec2\Shape\HostCpuOptionsRequest;
use Aws\Services\Ec2\Shape\HostMaintenance;
use Aws\Services\Ec2\Shape\HostRecovery;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AllocateHostsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AllocateHostsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_FAMILY;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_HOST_RECOVERY;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_HOST_MAINTENANCE;
    private static Schema $SCHEMA_ASSET_IDS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_CPU_OPTIONS;
    private static Schema $SCHEMA_AUTO_PLACEMENT;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_QUANTITY;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;

    public readonly ?HostRecovery $hostRecovery;
    public readonly ?HostMaintenance $hostMaintenance;
    public readonly ?AutoPlacement $autoPlacement;

    /**
     * @param ?string $instanceFamily Specifies the instance family to be supported by the Dedicated Hosts. If you specify
     *        an instance family, the Dedicated Hosts support multiple instance types within that instance family. If you
     * want the
     *        Dedicated Hosts to support a specific instance type only, omit this parameter and specify InstanceType
     * instead. You
     *        cannot specify InstanceFamily and InstanceType in the same request.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?HostRecovery $hostRecovery Indicates whether to enable or disable host recovery for the Dedicated Host. Host
     *        recovery is disabled by default. For more information, see Host recovery in the Amazon EC2 User Guide.
     * Default: off
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Amazon Web Services Outpost on which to allocate the
     *        Dedicated Host. If you specify OutpostArn, you can optionally specify AssetIds. If you are allocating the
     * Dedicated
     *        Host in a Region, omit this parameter.
     * @param ?HostMaintenance $hostMaintenance Indicates whether to enable or disable host maintenance for the Dedicated
     *        Host. For more information, see Host maintenance in the Amazon EC2 User Guide.
     * @param list<string>|null $assetIds
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     * @param ?HostCpuOptionsRequest $cpuOptions The CPU configuration options to apply to the Dedicated Host.
     * @param ?AutoPlacement $autoPlacement Indicates whether the host accepts any untargeted instance launches that match
     *        its instance type configuration, or if it only accepts Host tenancy instance launches that specify its unique
     * host
     *        ID. For more information, see Understanding auto-placement and affinity in the Amazon EC2 User Guide. Default:
     * off
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring Idempotency.
     * @param ?string $instanceType Specifies the instance type to be supported by the Dedicated Hosts. If you specify an
     *        instance type, the Dedicated Hosts support instances of the specified instance type only. If you want the
     * Dedicated
     *        Hosts to support multiple instance types in a specific instance family, omit this parameter and specify
     *        InstanceFamily instead. You cannot specify InstanceType and InstanceFamily in the same request.
     * @param ?int $quantity The number of Dedicated Hosts to allocate to your account with these parameters. If you are
     *        allocating the Dedicated Hosts on an Outpost, and you specify AssetIds, you can omit this parameter. In this
     * case,
     *        Amazon EC2 allocates a Dedicated Host on each specified hardware asset. If you specify both AssetIds and
     * Quantity,
     *        then the value that you specify for Quantity must be equal to the number of asset IDs specified.
     * @param ?string $availabilityZone The Availability Zone in which to allocate the Dedicated Host.
     */
    public function __construct(
        public readonly ?string $instanceFamily = null,
        public readonly ?array $tagSpecifications = null,
        HostRecovery|string|null $hostRecovery = null,
        public readonly ?string $outpostArn = null,
        HostMaintenance|string|null $hostMaintenance = null,
        public readonly ?array $assetIds = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?HostCpuOptionsRequest $cpuOptions = null,
        AutoPlacement|string|null $autoPlacement = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $instanceType = null,
        public readonly ?int $quantity = null,
        public readonly ?string $availabilityZone = null
    ) {
        $this->hostRecovery = $hostRecovery === null || $hostRecovery instanceof HostRecovery ? $hostRecovery : HostRecovery::fromValue($hostRecovery);
        $this->hostMaintenance = $hostMaintenance === null || $hostMaintenance instanceof HostMaintenance ? $hostMaintenance : HostMaintenance::fromValue($hostMaintenance);
        $this->autoPlacement = $autoPlacement === null || $autoPlacement instanceof AutoPlacement ? $autoPlacement : AutoPlacement::fromValue($autoPlacement);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::allocateHostsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_FAMILY = $m[0];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[1];
        self::$SCHEMA_HOST_RECOVERY = $m[2];
        self::$SCHEMA_OUTPOST_ARN = $m[3];
        self::$SCHEMA_HOST_MAINTENANCE = $m[4];
        self::$SCHEMA_ASSET_IDS = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[6];
        self::$SCHEMA_CPU_OPTIONS = $m[7];
        self::$SCHEMA_AUTO_PLACEMENT = $m[8];
        self::$SCHEMA_CLIENT_TOKEN = $m[9];
        self::$SCHEMA_INSTANCE_TYPE = $m[10];
        self::$SCHEMA_QUANTITY = $m[11];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[12];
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
        if (isset($this->instanceFamily)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_FAMILY, $this->instanceFamily, 0);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 1);
        }
        if (isset($this->hostRecovery)) {
            $serializer->serializeString(self::$SCHEMA_HOST_RECOVERY, $this->hostRecovery->value, 2);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 3);
        }
        if (isset($this->hostMaintenance)) {
            $serializer->serializeString(self::$SCHEMA_HOST_MAINTENANCE, $this->hostMaintenance->value, 4);
        }
        if (isset($this->assetIds)) {
            $serializer->serializeList(self::$SCHEMA_ASSET_IDS, $this->assetIds, 5);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 6);
        }
        if (isset($this->cpuOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CPU_OPTIONS, $this->cpuOptions, 7);
        }
        if (isset($this->autoPlacement)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_PLACEMENT, $this->autoPlacement->value, 8);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 9);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 10);
        }
        if (isset($this->quantity)) {
            $serializer->serializeInteger(self::$SCHEMA_QUANTITY, $this->quantity, 11);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceFamily,
            1 => $this->tagSpecifications,
            2 => $this->hostRecovery,
            3 => $this->outpostArn,
            4 => $this->hostMaintenance,
            5 => $this->assetIds,
            6 => $this->availabilityZoneId,
            7 => $this->cpuOptions,
            8 => $this->autoPlacement,
            9 => $this->clientToken,
            10 => $this->instanceType,
            11 => $this->quantity,
            12 => $this->availabilityZone,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceFamily,
            $this->tagSpecifications,
            $this->hostRecovery,
            $this->outpostArn,
            $this->hostMaintenance,
            $this->assetIds,
            $this->availabilityZoneId,
            $this->cpuOptions,
            $this->autoPlacement,
            $this->clientToken,
            $this->instanceType,
            $this->quantity,
            $this->availabilityZone
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
