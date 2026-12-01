<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\UpdateRuntimeOn;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetRuntimeManagementConfigResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#GetRuntimeManagementConfigResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_UPDATE_RUNTIME_ON;
    private static Schema $SCHEMA_FUNCTION_ARN;
    private static Schema $SCHEMA_RUNTIME_VERSION_ARN;

    public readonly ?UpdateRuntimeOn $updateRuntimeOn;

    /**
     * @param ?UpdateRuntimeOn $updateRuntimeOn The current runtime update mode of the function.
     * @param ?string $functionArn The Amazon Resource Name (ARN) of your function.
     * @param ?string $runtimeVersionArn The ARN of the runtime the function is configured to use. If the runtime update
     *        mode is Manual, the ARN is returned, otherwise null is returned.
     */
    public function __construct(
        UpdateRuntimeOn|string|null $updateRuntimeOn = null,
        public readonly ?string $functionArn = null,
        public readonly ?string $runtimeVersionArn = null
    ) {
        $this->updateRuntimeOn = $updateRuntimeOn === null || $updateRuntimeOn instanceof UpdateRuntimeOn ? $updateRuntimeOn : UpdateRuntimeOn::fromValue($updateRuntimeOn);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getRuntimeManagementConfigResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_UPDATE_RUNTIME_ON = $m[0];
        self::$SCHEMA_FUNCTION_ARN = $m[1];
        self::$SCHEMA_RUNTIME_VERSION_ARN = $m[2];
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
        if (isset($this->updateRuntimeOn)) {
            $serializer->serializeString(self::$SCHEMA_UPDATE_RUNTIME_ON, $this->updateRuntimeOn->value, 0);
        }
        if (isset($this->functionArn)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_ARN, $this->functionArn, 1);
        }
        if (isset($this->runtimeVersionArn)) {
            $serializer->serializeString(self::$SCHEMA_RUNTIME_VERSION_ARN, $this->runtimeVersionArn, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->updateRuntimeOn,
            1 => $this->functionArn,
            2 => $this->runtimeVersionArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->updateRuntimeOn,
            $this->functionArn,
            $this->runtimeVersionArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
