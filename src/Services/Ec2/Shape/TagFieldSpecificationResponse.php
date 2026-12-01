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
 * A single resource's tag configuration associated with the Flow Logs Amazon EC2 Tags feature fields in your custom log
 * format.
 */
final class TagFieldSpecificationResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TagFieldSpecificationResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_TAG_KEYS;

    public readonly ?TaggableResourceType $resourceType;

    /**
     * @param ?TaggableResourceType $resourceType The resource type for the tag keys associated with the Flow Logs Amazon
     *        EC2 Tags feature fields in your custom log format.
     * @param list<string>|null $tagKeys
     */
    public function __construct(
        TaggableResourceType|string|null $resourceType = null,
        public readonly ?array $tagKeys = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof TaggableResourceType ? $resourceType : TaggableResourceType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::tagFieldSpecificationResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_TYPE = $m[0];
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
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 0);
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
            0 => $this->resourceType,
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
            $this->resourceType,
            $this->tagKeys
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
