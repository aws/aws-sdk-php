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
 * The CPU options for the instance. Both the core count and threads per core must be specified in the request.
 */
final class LaunchTemplateCpuOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateCpuOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CORE_COUNT;
    private static Schema $SCHEMA_THREADS_PER_CORE;
    private static Schema $SCHEMA_AMD_SEV_SNP;
    private static Schema $SCHEMA_NESTED_VIRTUALIZATION;

    public readonly ?AmdSevSnpSpecification $amdSevSnp;
    public readonly ?NestedVirtualizationSpecification $nestedVirtualization;

    /**
     * @param ?int $coreCount The number of CPU cores for the instance.
     * @param ?int $threadsPerCore The number of threads per CPU core. To disable multithreading for the instance, specify a
     *        value of 1. Otherwise, specify the default value of 2.
     * @param ?AmdSevSnpSpecification $amdSevSnp Indicates whether to enable the instance for AMD SEV-SNP. AMD SEV-SNP is
     *        supported with M6a, R6a, and C6a instance types only. For more information, see AMD SEV-SNP for Amazon EC2
     * instances.
     * @param ?NestedVirtualizationSpecification $nestedVirtualization Indicates whether to enable the instance for nested
     *        virtualization. Nested virtualization is supported only on 8th generation Intel-based instance types (c8i,
     * m8i, r8i,
     *        and their flex variants). When nested virtualization is enabled, Virtual Secure Mode (VSM) is automatically
     * disabled
     *        for the instance.
     */
    public function __construct(
        public readonly ?int $coreCount = null,
        public readonly ?int $threadsPerCore = null,
        AmdSevSnpSpecification|string|null $amdSevSnp = null,
        NestedVirtualizationSpecification|string|null $nestedVirtualization = null
    ) {
        $this->amdSevSnp = $amdSevSnp === null || $amdSevSnp instanceof AmdSevSnpSpecification ? $amdSevSnp : AmdSevSnpSpecification::fromValue($amdSevSnp);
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
        $s = Schemas::launchTemplateCpuOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CORE_COUNT = $m[0];
        self::$SCHEMA_THREADS_PER_CORE = $m[1];
        self::$SCHEMA_AMD_SEV_SNP = $m[2];
        self::$SCHEMA_NESTED_VIRTUALIZATION = $m[3];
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
        if (isset($this->coreCount)) {
            $serializer->serializeInteger(self::$SCHEMA_CORE_COUNT, $this->coreCount, 0);
        }
        if (isset($this->threadsPerCore)) {
            $serializer->serializeInteger(self::$SCHEMA_THREADS_PER_CORE, $this->threadsPerCore, 1);
        }
        if (isset($this->amdSevSnp)) {
            $serializer->serializeString(self::$SCHEMA_AMD_SEV_SNP, $this->amdSevSnp->value, 2);
        }
        if (isset($this->nestedVirtualization)) {
            $serializer->serializeString(self::$SCHEMA_NESTED_VIRTUALIZATION, $this->nestedVirtualization->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->coreCount,
            1 => $this->threadsPerCore,
            2 => $this->amdSevSnp,
            3 => $this->nestedVirtualization,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->coreCount,
            $this->threadsPerCore,
            $this->amdSevSnp,
            $this->nestedVirtualization
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
