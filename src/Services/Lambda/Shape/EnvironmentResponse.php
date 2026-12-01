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
 * The results of an operation to update or read environment variables. If the operation succeeds, the response contains
 * the environment variables. If it fails, the response contains details about the error.
 */
final class EnvironmentResponse implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#EnvironmentResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VARIABLES;
    private static Schema $SCHEMA_ERROR;

    /**
     * @param array<string, string>|null $variables
     * @param ?EnvironmentError $error Error messages for environment variables that couldn't be applied.
     */
    public function __construct(
        /** @sensitive */
        public readonly ?array $variables = null,
        public readonly ?EnvironmentError $error = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::environmentResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VARIABLES = $m[0];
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
        if (isset($this->variables)) {
            $serializer->serializeMap(self::$SCHEMA_VARIABLES, $this->variables, 0);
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
            0 => $this->variables,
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
            $this->variables,
            $this->error
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
