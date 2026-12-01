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
 * Describes prefixes for Amazon Web Services services.
 */
final class PrefixList implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PrefixList';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDRS;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_PREFIX_LIST_NAME;

    /**
     * @param list<string>|null $cidrs
     * @param ?string $prefixListId The ID of the prefix.
     * @param ?string $prefixListName The name of the prefix.
     */
    public function __construct(
        public readonly ?array $cidrs = null,
        public readonly ?string $prefixListId = null,
        public readonly ?string $prefixListName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::prefixList();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDRS = $m[0];
        self::$SCHEMA_PREFIX_LIST_ID = $m[1];
        self::$SCHEMA_PREFIX_LIST_NAME = $m[2];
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
        if (isset($this->cidrs)) {
            $serializer->serializeList(self::$SCHEMA_CIDRS, $this->cidrs, 0);
        }
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 1);
        }
        if (isset($this->prefixListName)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_NAME, $this->prefixListName, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidrs,
            1 => $this->prefixListId,
            2 => $this->prefixListName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidrs,
            $this->prefixListId,
            $this->prefixListName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
