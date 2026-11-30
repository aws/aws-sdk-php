<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * A list of Lambda functions.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class ListFunctionsResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ListFunctionsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEXT_MARKER;
    private static Schema $SCHEMA_FUNCTIONS;

    /**
     * @param ?string $nextMarker The pagination token that's included if more results are available.
     * @param list<\Aws\Services\Lambda\Output\FunctionConfiguration>|null $functions
     */
    public function __construct(
        public readonly ?string $nextMarker = null,
        public readonly ?array $functions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listFunctionsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEXT_MARKER = $m[0];
        self::$SCHEMA_FUNCTIONS = $m[1];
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
        if (isset($this->nextMarker)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_MARKER, $this->nextMarker, 0);
        }
        if (isset($this->functions)) {
            $serializer->serializeList(self::$SCHEMA_FUNCTIONS, $this->functions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->nextMarker,
            1 => $this->functions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->nextMarker,
            $this->functions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
