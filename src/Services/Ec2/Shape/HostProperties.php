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
 * Describes the properties of a Dedicated Host.
 */
final class HostProperties implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#HostProperties';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CORES;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_FAMILY;
    private static Schema $SCHEMA_SOCKETS;
    private static Schema $SCHEMA_TOTAL_V_CPUS;

    /**
     * @param ?int $cores The number of cores on the Dedicated Host.
     * @param ?string $instanceType The instance type supported by the Dedicated Host. For example, m5.large. If the host
     *        supports multiple instance types, no instanceType is returned.
     * @param ?string $instanceFamily The instance family supported by the Dedicated Host. For example, m5.
     * @param ?int $sockets The number of sockets on the Dedicated Host.
     * @param ?int $totalVCpus The total number of vCPUs on the Dedicated Host.
     */
    public function __construct(
        public readonly ?int $cores = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $instanceFamily = null,
        public readonly ?int $sockets = null,
        public readonly ?int $totalVCpus = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::hostProperties();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CORES = $m[0];
        self::$SCHEMA_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_INSTANCE_FAMILY = $m[2];
        self::$SCHEMA_SOCKETS = $m[3];
        self::$SCHEMA_TOTAL_V_CPUS = $m[4];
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
        if (isset($this->cores)) {
            $serializer->serializeInteger(self::$SCHEMA_CORES, $this->cores, 0);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 1);
        }
        if (isset($this->instanceFamily)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_FAMILY, $this->instanceFamily, 2);
        }
        if (isset($this->sockets)) {
            $serializer->serializeInteger(self::$SCHEMA_SOCKETS, $this->sockets, 3);
        }
        if (isset($this->totalVCpus)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_V_CPUS, $this->totalVCpus, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cores,
            1 => $this->instanceType,
            2 => $this->instanceFamily,
            3 => $this->sockets,
            4 => $this->totalVCpus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cores,
            $this->instanceType,
            $this->instanceFamily,
            $this->sockets,
            $this->totalVCpus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
