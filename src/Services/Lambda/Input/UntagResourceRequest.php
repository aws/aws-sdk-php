<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class UntagResourceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#UntagResourceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE;
    private static Schema $SCHEMA_TAG_KEYS;

    /**
     * @param ?string $resource The resource's Amazon Resource Name (ARN). Note: Lambda does not support removing tags from
     *        versions or aliases, for example function versions or function aliases.
     * @param list<string>|null $tagKeys
     */
    public function __construct(
        public readonly ?string $resource = null,
        public readonly ?array $tagKeys = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::untagResourceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE = $m[0];
        self::$SCHEMA_TAG_KEYS = $m[1];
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
        if (isset($this->resource)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE, $this->resource, 0);
        }
        if (isset($this->tagKeys)) {
            $serializer->serializeList(self::$SCHEMA_TAG_KEYS, $this->tagKeys, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resource,
            1 => $this->tagKeys,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resource,
            $this->tagKeys
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
