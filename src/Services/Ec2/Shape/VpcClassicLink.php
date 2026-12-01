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
 * Deprecated. Describes whether a VPC is enabled for ClassicLink.
 */
final class VpcClassicLink implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcClassicLink';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLASSIC_LINK_ENABLED;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VPC_ID;

    /**
     * @param ?bool $classicLinkEnabled Indicates whether the VPC is enabled for ClassicLink.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $vpcId The ID of the VPC.
     */
    public function __construct(
        public readonly ?bool $classicLinkEnabled = null,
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
        $s = Schemas::vpcClassicLink();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLASSIC_LINK_ENABLED = $m[0];
        self::$SCHEMA_TAGS = $m[1];
        self::$SCHEMA_VPC_ID = $m[2];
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
        if (isset($this->classicLinkEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_CLASSIC_LINK_ENABLED, $this->classicLinkEnabled, 0);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 1);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->classicLinkEnabled,
            1 => $this->tags,
            2 => $this->vpcId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->classicLinkEnabled,
            $this->tags,
            $this->vpcId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
