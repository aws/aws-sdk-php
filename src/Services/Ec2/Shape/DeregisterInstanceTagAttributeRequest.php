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
 * Information about the tag keys to deregister for the current Region. You can either specify individual tag keys or
 * deregister all tag keys in the current Region. You must specify either IncludeAllTagsOfInstance or InstanceTagKeys in
 * the request
 */
final class DeregisterInstanceTagAttributeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeregisterInstanceTagAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INCLUDE_ALL_TAGS_OF_INSTANCE;
    private static Schema $SCHEMA_INSTANCE_TAG_KEYS;

    /**
     * @param ?bool $includeAllTagsOfInstance Indicates whether to deregister all tag keys in the current Region. Specify
     *        false to deregister all tag keys.
     * @param list<string>|null $instanceTagKeys
     */
    public function __construct(
        public readonly ?bool $includeAllTagsOfInstance = null,
        public readonly ?array $instanceTagKeys = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deregisterInstanceTagAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INCLUDE_ALL_TAGS_OF_INSTANCE = $m[0];
        self::$SCHEMA_INSTANCE_TAG_KEYS = $m[1];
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
        if (isset($this->includeAllTagsOfInstance)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_ALL_TAGS_OF_INSTANCE, $this->includeAllTagsOfInstance, 0);
        }
        if (isset($this->instanceTagKeys)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TAG_KEYS, $this->instanceTagKeys, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->includeAllTagsOfInstance,
            1 => $this->instanceTagKeys,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->includeAllTagsOfInstance,
            $this->instanceTagKeys
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
