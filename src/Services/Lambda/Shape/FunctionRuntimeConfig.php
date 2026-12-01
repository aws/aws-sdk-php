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
 * The customer-managed runtime configuration for your function. Specifies the customer-managed runtime and the runtime
 * alias that your function uses.
 */
final class FunctionRuntimeConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#FunctionRuntimeConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RUNTIME_ARN;
    private static Schema $SCHEMA_RUNTIME_ALIAS;

    /**
     * @param ?string $runtimeArn The Amazon Resource Name (ARN) of the customer-managed runtime that your function uses.
     * @param ?string $runtimeAlias The name of the customer-managed runtime alias that your function uses. A runtime alias
     *        is a name that points to a runtime version.
     */
    public function __construct(
        public readonly ?string $runtimeArn = null,
        public readonly ?string $runtimeAlias = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::functionRuntimeConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RUNTIME_ARN = $m[0];
        self::$SCHEMA_RUNTIME_ALIAS = $m[1];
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
        if (isset($this->runtimeArn)) {
            $serializer->serializeString(self::$SCHEMA_RUNTIME_ARN, $this->runtimeArn, 0);
        }
        if (isset($this->runtimeAlias)) {
            $serializer->serializeString(self::$SCHEMA_RUNTIME_ALIAS, $this->runtimeAlias, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->runtimeArn,
            1 => $this->runtimeAlias,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->runtimeArn,
            $this->runtimeAlias
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
