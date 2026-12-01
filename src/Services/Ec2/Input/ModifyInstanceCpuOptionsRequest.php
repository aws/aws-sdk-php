<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\NestedVirtualizationSpecification;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyInstanceCpuOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyInstanceCpuOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_CORE_COUNT;
    private static Schema $SCHEMA_THREADS_PER_CORE;
    private static Schema $SCHEMA_NESTED_VIRTUALIZATION;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?NestedVirtualizationSpecification $nestedVirtualization;

    /**
     * @param ?string $instanceId The ID of the instance to update.
     * @param ?int $coreCount The number of CPU cores to activate for the specified instance.
     * @param ?int $threadsPerCore The number of threads to run for each CPU core.
     * @param ?NestedVirtualizationSpecification $nestedVirtualization Indicates whether to enable or disable nested
     *        virtualization for the instance. When nested virtualization is enabled, Virtual Secure Mode (VSM) is
     * automatically
     *        disabled for the instance.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?int $coreCount = null,
        public readonly ?int $threadsPerCore = null,
        NestedVirtualizationSpecification|string|null $nestedVirtualization = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->nestedVirtualization = $nestedVirtualization === null || $nestedVirtualization instanceof NestedVirtualizationSpecification ? $nestedVirtualization : NestedVirtualizationSpecification::fromValue($nestedVirtualization);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyInstanceCpuOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_CORE_COUNT = $m[1];
        self::$SCHEMA_THREADS_PER_CORE = $m[2];
        self::$SCHEMA_NESTED_VIRTUALIZATION = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->coreCount)) {
            $serializer->serializeInteger(self::$SCHEMA_CORE_COUNT, $this->coreCount, 1);
        }
        if (isset($this->threadsPerCore)) {
            $serializer->serializeInteger(self::$SCHEMA_THREADS_PER_CORE, $this->threadsPerCore, 2);
        }
        if (isset($this->nestedVirtualization)) {
            $serializer->serializeString(self::$SCHEMA_NESTED_VIRTUALIZATION, $this->nestedVirtualization->value, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->coreCount,
            2 => $this->threadsPerCore,
            3 => $this->nestedVirtualization,
            4 => $this->dryRun,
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
            $this->coreCount,
            $this->threadsPerCore,
            $this->nestedVirtualization,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
