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
 * A resource type to include in the report. Associated options can also be specified if the resource type is a launch
 * template.
 */
final class ImageUsageResourceTypeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageUsageResourceTypeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_TYPE_OPTIONS;

    /**
     * @param ?string $resourceType The resource type. Valid values: ec2:Instance | ec2:LaunchTemplate |
     *        imagebuilder:ImageRecipe | imagebuilder:ContainerRecipe
     * @param list<\Aws\Services\Ec2\Shape\ImageUsageResourceTypeOptionRequest>|null $resourceTypeOptions
     */
    public function __construct(
        public readonly ?string $resourceType = null,
        public readonly ?array $resourceTypeOptions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageUsageResourceTypeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_TYPE = $m[0];
        self::$SCHEMA_RESOURCE_TYPE_OPTIONS = $m[1];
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
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType, 0);
        }
        if (isset($this->resourceTypeOptions)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_TYPE_OPTIONS, $this->resourceTypeOptions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceType,
            1 => $this->resourceTypeOptions,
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
            $this->resourceTypeOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
