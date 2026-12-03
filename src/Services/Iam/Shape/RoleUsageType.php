<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains details about how a service-linked role is used, if that information is returned by the
 * service. This data type is used as a response element in the GetServiceLinkedRoleDeletionStatus operation.
 */
final class RoleUsageType implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#RoleUsageType';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REGION;
    private static Schema $SCHEMA_RESOURCES;

    /**
     * @param ?string $region The name of the Region where the service-linked role is being used.
     * @param list<string>|null $resources
     */
    public function __construct(
        public readonly ?string $region = null,
        public readonly ?array $resources = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::roleUsageType();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REGION = $m[0];
        self::$SCHEMA_RESOURCES = $m[1];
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
        if (isset($this->region)) {
            $serializer->serializeString(self::$SCHEMA_REGION, $this->region, 0);
        }
        if (isset($this->resources)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCES, $this->resources, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->region,
            1 => $this->resources,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->region,
            $this->resources
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
