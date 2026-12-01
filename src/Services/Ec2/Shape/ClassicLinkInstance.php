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
 * Deprecated. Describes a linked EC2-Classic instance.
 */
final class ClassicLinkInstance implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClassicLinkInstance';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VPC_ID;

    /**
     * @param list<\Aws\Services\Ec2\Shape\GroupIdentifier>|null $groups
     * @param ?string $instanceId The ID of the instance.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $vpcId The ID of the VPC.
     */
    public function __construct(
        public readonly ?array $groups = null,
        public readonly ?string $instanceId = null,
        public readonly ?array $tags = null,
        public readonly ?string $vpcId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::classicLinkInstance();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUPS = $m[0];
        self::$SCHEMA_INSTANCE_ID = $m[1];
        self::$SCHEMA_TAGS = $m[2];
        self::$SCHEMA_VPC_ID = $m[3];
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
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 0);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groups,
            1 => $this->instanceId,
            2 => $this->tags,
            3 => $this->vpcId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groups,
            $this->instanceId,
            $this->tags,
            $this->vpcId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
