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
 * Amazon Elastic Inference is no longer available. Describes the Inference accelerators for the instance type.
 */
final class InferenceAcceleratorInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InferenceAcceleratorInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACCELERATORS;
    private static Schema $SCHEMA_TOTAL_INFERENCE_MEMORY_IN_MI_B;

    /**
     * @param list<\Aws\Services\Ec2\Shape\InferenceDeviceInfo>|null $accelerators
     * @param ?int $totalInferenceMemoryInMiB The total size of the memory for the inference accelerators for the instance
     *        type, in MiB.
     */
    public function __construct(
        public readonly ?array $accelerators = null,
        public readonly ?int $totalInferenceMemoryInMiB = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::inferenceAcceleratorInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACCELERATORS = $m[0];
        self::$SCHEMA_TOTAL_INFERENCE_MEMORY_IN_MI_B = $m[1];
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
        if (isset($this->accelerators)) {
            $serializer->serializeList(self::$SCHEMA_ACCELERATORS, $this->accelerators, 0);
        }
        if (isset($this->totalInferenceMemoryInMiB)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_INFERENCE_MEMORY_IN_MI_B, $this->totalInferenceMemoryInMiB, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->accelerators,
            1 => $this->totalInferenceMemoryInMiB,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->accelerators,
            $this->totalInferenceMemoryInMiB
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
