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
 * One or more targets associated with the specified event window. Only one type of target (instance ID, instance tag,
 * or Dedicated Host ID) can be associated with an event window.
 */
final class InstanceEventWindowAssociationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceEventWindowAssociationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_IDS;
    private static Schema $SCHEMA_INSTANCE_TAGS;
    private static Schema $SCHEMA_DEDICATED_HOST_IDS;

    /**
     * @param list<string>|null $instanceIds
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $instanceTags
     * @param list<string>|null $dedicatedHostIds
     */
    public function __construct(
        public readonly ?array $instanceIds = null,
        public readonly ?array $instanceTags = null,
        public readonly ?array $dedicatedHostIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceEventWindowAssociationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_IDS = $m[0];
        self::$SCHEMA_INSTANCE_TAGS = $m[1];
        self::$SCHEMA_DEDICATED_HOST_IDS = $m[2];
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
        if (isset($this->instanceIds)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_IDS, $this->instanceIds, 0);
        }
        if (isset($this->instanceTags)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TAGS, $this->instanceTags, 1);
        }
        if (isset($this->dedicatedHostIds)) {
            $serializer->serializeList(self::$SCHEMA_DEDICATED_HOST_IDS, $this->dedicatedHostIds, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceIds,
            1 => $this->instanceTags,
            2 => $this->dedicatedHostIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceIds,
            $this->instanceTags,
            $this->dedicatedHostIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
