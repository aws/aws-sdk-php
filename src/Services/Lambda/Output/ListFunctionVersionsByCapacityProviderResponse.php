<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ListFunctionVersionsByCapacityProviderResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_ARN;
    private static Schema $SCHEMA_FUNCTION_VERSIONS;
    private static Schema $SCHEMA_NEXT_MARKER;

    /**
     * @param ?string $capacityProviderArn The Amazon Resource Name (ARN) of the capacity provider.
     * @param list<\Aws\Services\Lambda\Shape\FunctionVersionsByCapacityProviderListItem>|null $functionVersions
     * @param ?string $nextMarker The pagination token that's included if more results are available.
     */
    public function __construct(
        public readonly ?string $capacityProviderArn = null,
        public readonly ?array $functionVersions = null,
        public readonly ?string $nextMarker = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listFunctionVersionsByCapacityProviderResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_PROVIDER_ARN = $m[0];
        self::$SCHEMA_FUNCTION_VERSIONS = $m[1];
        self::$SCHEMA_NEXT_MARKER = $m[2];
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
        if (isset($this->capacityProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_PROVIDER_ARN, $this->capacityProviderArn, 0);
        }
        if (isset($this->functionVersions)) {
            $serializer->serializeList(self::$SCHEMA_FUNCTION_VERSIONS, $this->functionVersions, 1);
        }
        if (isset($this->nextMarker)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_MARKER, $this->nextMarker, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityProviderArn,
            1 => $this->functionVersions,
            2 => $this->nextMarker,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityProviderArn,
            $this->functionVersions,
            $this->nextMarker
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
