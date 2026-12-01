<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AutoPlacement;
use Aws\Services\Ec2\Shape\HostMaintenance;
use Aws\Services\Ec2\Shape\HostRecovery;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyHostsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyHostsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HOST_IDS;
    private static Schema $SCHEMA_HOST_RECOVERY;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_FAMILY;
    private static Schema $SCHEMA_HOST_MAINTENANCE;
    private static Schema $SCHEMA_AUTO_PLACEMENT;

    public readonly ?HostRecovery $hostRecovery;
    public readonly ?HostMaintenance $hostMaintenance;
    public readonly ?AutoPlacement $autoPlacement;

    /**
     * @param list<string>|null $hostIds
     * @param ?HostRecovery $hostRecovery Indicates whether to enable or disable host recovery for the Dedicated Host. For
     *        more information, see Host recovery in the Amazon EC2 User Guide.
     * @param ?string $instanceType Specifies the instance type to be supported by the Dedicated Host. Specify this
     *        parameter to modify a Dedicated Host to support only a specific instance type. If you want to modify a
     * Dedicated Host
     *        to support multiple instance types in its current instance family, omit this parameter and specify
     * InstanceFamily
     *        instead. You cannot specify InstanceType and InstanceFamily in the same request.
     * @param ?string $instanceFamily Specifies the instance family to be supported by the Dedicated Host. Specify this
     *        parameter to modify a Dedicated Host to support multiple instance types within its current instance family. If
     * you
     *        want to modify a Dedicated Host to support a specific instance type only, omit this parameter and specify
     *        InstanceType instead. You cannot specify InstanceFamily and InstanceType in the same request.
     * @param ?HostMaintenance $hostMaintenance Indicates whether to enable or disable host maintenance for the Dedicated
     *        Host. For more information, see Host maintenance in the Amazon EC2 User Guide.
     * @param ?AutoPlacement $autoPlacement Specify whether to enable or disable auto-placement.
     */
    public function __construct(
        public readonly ?array $hostIds = null,
        HostRecovery|string|null $hostRecovery = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $instanceFamily = null,
        HostMaintenance|string|null $hostMaintenance = null,
        AutoPlacement|string|null $autoPlacement = null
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
        $s = Schemas::modifyHostsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HOST_IDS = $m[0];
        self::$SCHEMA_HOST_RECOVERY = $m[1];
        self::$SCHEMA_INSTANCE_TYPE = $m[2];
        self::$SCHEMA_INSTANCE_FAMILY = $m[3];
        self::$SCHEMA_HOST_MAINTENANCE = $m[4];
        self::$SCHEMA_AUTO_PLACEMENT = $m[5];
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
        if (isset($this->hostIds)) {
            $serializer->serializeList(self::$SCHEMA_HOST_IDS, $this->hostIds, 0);
        }
        if (isset($this->hostRecovery)) {
            $serializer->serializeString(self::$SCHEMA_HOST_RECOVERY, $this->hostRecovery->value, 1);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 2);
        }
        if (isset($this->instanceFamily)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_FAMILY, $this->instanceFamily, 3);
        }
        if (isset($this->hostMaintenance)) {
            $serializer->serializeString(self::$SCHEMA_HOST_MAINTENANCE, $this->hostMaintenance->value, 4);
        }
        if (isset($this->autoPlacement)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_PLACEMENT, $this->autoPlacement->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->hostIds,
            1 => $this->hostRecovery,
            2 => $this->instanceType,
            3 => $this->instanceFamily,
            4 => $this->hostMaintenance,
            5 => $this->autoPlacement,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->hostIds,
            $this->hostRecovery,
            $this->instanceType,
            $this->instanceFamily,
            $this->hostMaintenance,
            $this->autoPlacement
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
