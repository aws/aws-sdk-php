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
 * Configuration that defines the scaling behavior for a Lambda Managed Instances function, including the minimum and
 * maximum number of execution environments that can be provisioned.
 */
final class FunctionScalingConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#FunctionScalingConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MIN_EXECUTION_ENVIRONMENTS;
    private static Schema $SCHEMA_MAX_EXECUTION_ENVIRONMENTS;

    /**
     * @param ?int $minExecutionEnvironments The minimum number of execution environments to maintain for the function.
     * @param ?int $maxExecutionEnvironments The maximum number of execution environments that can be provisioned for the
     *        function.
     */
    public function __construct(
        public readonly ?int $minExecutionEnvironments = null,
        public readonly ?int $maxExecutionEnvironments = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::functionScalingConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MIN_EXECUTION_ENVIRONMENTS = $m[0];
        self::$SCHEMA_MAX_EXECUTION_ENVIRONMENTS = $m[1];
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
        if (isset($this->minExecutionEnvironments)) {
            $serializer->serializeInteger(self::$SCHEMA_MIN_EXECUTION_ENVIRONMENTS, $this->minExecutionEnvironments, 0);
        }
        if (isset($this->maxExecutionEnvironments)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_EXECUTION_ENVIRONMENTS, $this->maxExecutionEnvironments, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->minExecutionEnvironments,
            1 => $this->maxExecutionEnvironments,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->minExecutionEnvironments,
            $this->maxExecutionEnvironments
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
