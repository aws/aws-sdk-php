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
 * Describes the FPGAs for the instance type.
 */
final class FpgaInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FpgaInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FPGAS;
    private static Schema $SCHEMA_TOTAL_FPGA_MEMORY_IN_MI_B;

    /**
     * @param list<\Aws\Services\Ec2\Shape\FpgaDeviceInfo>|null $fpgas
     * @param ?int $totalFpgaMemoryInMiB The total memory of all FPGA accelerators for the instance type.
     */
    public function __construct(
        public readonly ?array $fpgas = null,
        public readonly ?int $totalFpgaMemoryInMiB = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fpgaInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FPGAS = $m[0];
        self::$SCHEMA_TOTAL_FPGA_MEMORY_IN_MI_B = $m[1];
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
        if (isset($this->fpgas)) {
            $serializer->serializeList(self::$SCHEMA_FPGAS, $this->fpgas, 0);
        }
        if (isset($this->totalFpgaMemoryInMiB)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_FPGA_MEMORY_IN_MI_B, $this->totalFpgaMemoryInMiB, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fpgas,
            1 => $this->totalFpgaMemoryInMiB,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fpgas,
            $this->totalFpgaMemoryInMiB
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
