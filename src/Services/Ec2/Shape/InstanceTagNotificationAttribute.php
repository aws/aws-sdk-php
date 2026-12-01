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
 * Describes the registered tag keys for the current Region.
 */
final class InstanceTagNotificationAttribute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceTagNotificationAttribute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_TAG_KEYS;
    private static Schema $SCHEMA_INCLUDE_ALL_TAGS_OF_INSTANCE;

    /**
     * @param list<string>|null $instanceTagKeys
     * @param ?bool $includeAllTagsOfInstance Indicates wheter all tag keys in the current Region are registered to appear
     *        in scheduled event notifications. true indicates that all tag keys in the current Region are registered.
     */
    public function __construct(
        public readonly ?array $instanceTagKeys = null,
        public readonly ?bool $includeAllTagsOfInstance = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceTagNotificationAttribute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_TAG_KEYS = $m[0];
        self::$SCHEMA_INCLUDE_ALL_TAGS_OF_INSTANCE = $m[1];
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
        if (isset($this->instanceTagKeys)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TAG_KEYS, $this->instanceTagKeys, 0);
        }
        if (isset($this->includeAllTagsOfInstance)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_ALL_TAGS_OF_INSTANCE, $this->includeAllTagsOfInstance, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceTagKeys,
            1 => $this->includeAllTagsOfInstance,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceTagKeys,
            $this->includeAllTagsOfInstance
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
