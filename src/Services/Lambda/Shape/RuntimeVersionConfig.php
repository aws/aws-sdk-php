<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * The ARN of the runtime and any errors that occured.
 */
final class RuntimeVersionConfig implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#RuntimeVersionConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RUNTIME_VERSION_ARN;
    private static Schema $SCHEMA_ERROR;

    /**
     * @param ?string $runtimeVersionArn The ARN of the runtime version you want the function to use.
     * @param ?RuntimeVersionError $error Error response when Lambda is unable to retrieve the runtime version for a
     *        function.
     */
    public function __construct(
        public readonly ?string $runtimeVersionArn = null,
        public readonly ?RuntimeVersionError $error = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::runtimeVersionConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RUNTIME_VERSION_ARN = $m[0];
        self::$SCHEMA_ERROR = $m[1];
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
        if (isset($this->runtimeVersionArn)) {
            $serializer->serializeString(self::$SCHEMA_RUNTIME_VERSION_ARN, $this->runtimeVersionArn, 0);
        }
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->runtimeVersionArn,
            1 => $this->error,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->runtimeVersionArn,
            $this->error
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
