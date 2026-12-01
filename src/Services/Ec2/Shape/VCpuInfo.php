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
 * Describes the vCPU configurations for the instance type.
 */
final class VCpuInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VCpuInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEFAULT_V_CPUS;
    private static Schema $SCHEMA_DEFAULT_CORES;
    private static Schema $SCHEMA_DEFAULT_THREADS_PER_CORE;
    private static Schema $SCHEMA_VALID_CORES;
    private static Schema $SCHEMA_VALID_THREADS_PER_CORE;

    /**
     * @param ?int $defaultVCpus The default number of vCPUs for the instance type.
     * @param ?int $defaultCores The default number of cores for the instance type.
     * @param ?int $defaultThreadsPerCore The default number of threads per core for the instance type.
     * @param list<int>|null $validCores
     * @param list<int>|null $validThreadsPerCore
     */
    public function __construct(
        public readonly ?int $defaultVCpus = null,
        public readonly ?int $defaultCores = null,
        public readonly ?int $defaultThreadsPerCore = null,
        public readonly ?array $validCores = null,
        public readonly ?array $validThreadsPerCore = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vCpuInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEFAULT_V_CPUS = $m[0];
        self::$SCHEMA_DEFAULT_CORES = $m[1];
        self::$SCHEMA_DEFAULT_THREADS_PER_CORE = $m[2];
        self::$SCHEMA_VALID_CORES = $m[3];
        self::$SCHEMA_VALID_THREADS_PER_CORE = $m[4];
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
        if (isset($this->defaultVCpus)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_V_CPUS, $this->defaultVCpus, 0);
        }
        if (isset($this->defaultCores)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_CORES, $this->defaultCores, 1);
        }
        if (isset($this->defaultThreadsPerCore)) {
            $serializer->serializeInteger(self::$SCHEMA_DEFAULT_THREADS_PER_CORE, $this->defaultThreadsPerCore, 2);
        }
        if (isset($this->validCores)) {
            $serializer->serializeList(self::$SCHEMA_VALID_CORES, $this->validCores, 3);
        }
        if (isset($this->validThreadsPerCore)) {
            $serializer->serializeList(self::$SCHEMA_VALID_THREADS_PER_CORE, $this->validThreadsPerCore, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->defaultVCpus,
            1 => $this->defaultCores,
            2 => $this->defaultThreadsPerCore,
            3 => $this->validCores,
            4 => $this->validThreadsPerCore,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->defaultVCpus,
            $this->defaultCores,
            $this->defaultThreadsPerCore,
            $this->validCores,
            $this->validThreadsPerCore
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
