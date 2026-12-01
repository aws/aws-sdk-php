<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Configuration for Lambda-managed instances used by the capacity provider.
 */
final class LambdaManagedInstancesCapacityProviderConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#LambdaManagedInstancesCapacityProviderConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_ARN;
    private static Schema $SCHEMA_PER_EXECUTION_ENVIRONMENT_MAX_CONCURRENCY;
    private static Schema $SCHEMA_EXECUTION_ENVIRONMENT_MEMORY_GI_B_PER_V_CPU;

    /**
     * @param ?string $capacityProviderArn The Amazon Resource Name (ARN) of the capacity provider.
     * @param ?int $perExecutionEnvironmentMaxConcurrency The maximum number of concurrent execution environments that can
     *        run on each compute instance.
     * @param ?float $executionEnvironmentMemoryGiBPerVCpu The amount of memory in GiB allocated per vCPU for execution
     *        environments.
     */
    public function __construct(
        public readonly ?string $capacityProviderArn = null,
        public readonly ?int $perExecutionEnvironmentMaxConcurrency = null,
        public readonly ?float $executionEnvironmentMemoryGiBPerVCpu = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::lambdaManagedInstancesCapacityProviderConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_PROVIDER_ARN = $m[0];
        self::$SCHEMA_PER_EXECUTION_ENVIRONMENT_MAX_CONCURRENCY = $m[1];
        self::$SCHEMA_EXECUTION_ENVIRONMENT_MEMORY_GI_B_PER_V_CPU = $m[2];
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
        if (isset($this->capacityProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_PROVIDER_ARN, $this->capacityProviderArn, 0);
        }
        if (isset($this->perExecutionEnvironmentMaxConcurrency)) {
            $serializer->serializeInteger(self::$SCHEMA_PER_EXECUTION_ENVIRONMENT_MAX_CONCURRENCY, $this->perExecutionEnvironmentMaxConcurrency, 1);
        }
        if (isset($this->executionEnvironmentMemoryGiBPerVCpu)) {
            $serializer->serializeFloat(self::$SCHEMA_EXECUTION_ENVIRONMENT_MEMORY_GI_B_PER_V_CPU, $this->executionEnvironmentMemoryGiBPerVCpu, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityProviderArn,
            1 => $this->perExecutionEnvironmentMaxConcurrency,
            2 => $this->executionEnvironmentMemoryGiBPerVCpu,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityProviderArn,
            $this->perExecutionEnvironmentMaxConcurrency,
            $this->executionEnvironmentMemoryGiBPerVCpu
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
