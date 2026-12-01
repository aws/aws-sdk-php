<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\FunctionScalingConfig;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetFunctionScalingConfigResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#GetFunctionScalingConfigResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_ARN;
    private static Schema $SCHEMA_APPLIED_FUNCTION_SCALING_CONFIG;
    private static Schema $SCHEMA_REQUESTED_FUNCTION_SCALING_CONFIG;

    /**
     * @param ?string $functionArn The Amazon Resource Name (ARN) of the function.
     * @param ?FunctionScalingConfig $appliedFunctionScalingConfig The scaling configuration that is currently applied to
     *        the function. This represents the actual scaling settings in effect.
     * @param ?FunctionScalingConfig $requestedFunctionScalingConfig The scaling configuration that was requested for the
     *        function.
     */
    public function __construct(
        public readonly ?string $functionArn = null,
        public readonly ?FunctionScalingConfig $appliedFunctionScalingConfig = null,
        public readonly ?FunctionScalingConfig $requestedFunctionScalingConfig = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getFunctionScalingConfigResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_ARN = $m[0];
        self::$SCHEMA_APPLIED_FUNCTION_SCALING_CONFIG = $m[1];
        self::$SCHEMA_REQUESTED_FUNCTION_SCALING_CONFIG = $m[2];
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
        if (isset($this->functionArn)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_ARN, $this->functionArn, 0);
        }
        if (isset($this->appliedFunctionScalingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_APPLIED_FUNCTION_SCALING_CONFIG, $this->appliedFunctionScalingConfig, 1);
        }
        if (isset($this->requestedFunctionScalingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_REQUESTED_FUNCTION_SCALING_CONFIG, $this->requestedFunctionScalingConfig, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionArn,
            1 => $this->appliedFunctionScalingConfig,
            2 => $this->requestedFunctionScalingConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->functionArn,
            $this->appliedFunctionScalingConfig,
            $this->requestedFunctionScalingConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
