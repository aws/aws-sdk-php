<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\Architecture;
use Aws\Services\Lambda\Shape\Runtime;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ListLayersRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ListLayersRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_COMPATIBLE_ARCHITECTURE;
    private static Schema $SCHEMA_COMPATIBLE_RUNTIME;
    private static Schema $SCHEMA_MARKER;
    private static Schema $SCHEMA_MAX_ITEMS;
    private static Schema $SCHEMA_STATES;

    public readonly ?Architecture $compatibleArchitecture;
    public readonly ?Runtime $compatibleRuntime;

    /**
     * @param ?Architecture $compatibleArchitecture The compatible instruction set architecture.
     * @param ?Runtime $compatibleRuntime A runtime identifier. The following list includes deprecated runtimes. For more
     *        information, see Runtime use after deprecation. For a list of all currently supported runtimes, see Supported
     *        runtimes.
     * @param ?string $marker A pagination token returned by a previous call.
     * @param ?int $maxItems The maximum number of layers to return.
     * @param list<\Aws\Services\Lambda\Shape\LayerStateFilter>|null $states
     */
    public function __construct(
        Architecture|string|null $compatibleArchitecture = null,
        Runtime|string|null $compatibleRuntime = null,
        public readonly ?string $marker = null,
        public readonly ?int $maxItems = null,
        public readonly ?array $states = null
    ) {
        $this->compatibleArchitecture = $compatibleArchitecture === null || $compatibleArchitecture instanceof Architecture ? $compatibleArchitecture : Architecture::fromValue($compatibleArchitecture);
        $this->compatibleRuntime = $compatibleRuntime === null || $compatibleRuntime instanceof Runtime ? $compatibleRuntime : Runtime::fromValue($compatibleRuntime);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listLayersRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_COMPATIBLE_ARCHITECTURE = $m[0];
        self::$SCHEMA_COMPATIBLE_RUNTIME = $m[1];
        self::$SCHEMA_MARKER = $m[2];
        self::$SCHEMA_MAX_ITEMS = $m[3];
        self::$SCHEMA_STATES = $m[4];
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
     * Get the pagination token.
     */
    public function getPaginationToken(): ?string
    {
        return $this->marker;
    }

    /**
     * Create a copy with a pagination token.
     *
     * @param string|array<array-key, mixed>|null $token Token of type `string|null`.
     */
    public function withPaginationToken(string|array|null $token): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MARKER, $token);
    }

    /**
     * Get the pagination page size.
     */
    public function getPaginationPageSize(): ?int
    {
        return $this->maxItems;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MAX_ITEMS, $pageSize);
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
        if (isset($this->compatibleArchitecture)) {
            $serializer->serializeString(self::$SCHEMA_COMPATIBLE_ARCHITECTURE, $this->compatibleArchitecture->value, 0);
        }
        if (isset($this->compatibleRuntime)) {
            $serializer->serializeString(self::$SCHEMA_COMPATIBLE_RUNTIME, $this->compatibleRuntime->value, 1);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 2);
        }
        if (isset($this->maxItems)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ITEMS, $this->maxItems, 3);
        }
        if (isset($this->states)) {
            $serializer->serializeList(self::$SCHEMA_STATES, $this->states, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->compatibleArchitecture,
            1 => $this->compatibleRuntime,
            2 => $this->marker,
            3 => $this->maxItems,
            4 => $this->states,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->compatibleArchitecture,
            $this->compatibleRuntime,
            $this->marker,
            $this->maxItems,
            $this->states
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
