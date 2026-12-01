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
 * The architecture type, virtualization type, and other attributes for the instance types. When you specify instance
 * attributes, Amazon EC2 will identify instance types with those attributes. If you specify
 * InstanceRequirementsWithMetadataRequest, you can't specify InstanceTypes.
 */
final class InstanceRequirementsWithMetadataRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceRequirementsWithMetadataRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ARCHITECTURE_TYPES;
    private static Schema $SCHEMA_VIRTUALIZATION_TYPES;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\ArchitectureType>|null $architectureTypes
     * @param list<\Aws\Services\Ec2\Shape\VirtualizationType>|null $virtualizationTypes
     * @param ?InstanceRequirementsRequest $instanceRequirements The attributes for the instance types. When you specify
     *        instance attributes, Amazon EC2 will identify instance types with those attributes.
     */
    public function __construct(
        public readonly ?array $architectureTypes = null,
        public readonly ?array $virtualizationTypes = null,
        public readonly ?InstanceRequirementsRequest $instanceRequirements = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceRequirementsWithMetadataRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ARCHITECTURE_TYPES = $m[0];
        self::$SCHEMA_VIRTUALIZATION_TYPES = $m[1];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[2];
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
        if (isset($this->architectureTypes)) {
            $serializer->serializeList(self::$SCHEMA_ARCHITECTURE_TYPES, $this->architectureTypes, 0);
        }
        if (isset($this->virtualizationTypes)) {
            $serializer->serializeList(self::$SCHEMA_VIRTUALIZATION_TYPES, $this->virtualizationTypes, 1);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->architectureTypes,
            1 => $this->virtualizationTypes,
            2 => $this->instanceRequirements,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->architectureTypes,
            $this->virtualizationTypes,
            $this->instanceRequirements
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
