<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A structure that contains information about a resource associated with a tenant.
 */
final class TenantResource implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#TenantResource';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_ARN;

    public readonly ?ResourceType $resourceType;

    /**
     * @param ?ResourceType $resourceType The type of resource associated with the tenant. Valid values are EMAIL_IDENTITY,
     *        CONFIGURATION_SET, or EMAIL_TEMPLATE.
     * @param ?string $resourceArn The Amazon Resource Name (ARN) of the resource associated with the tenant.
     */
    public function __construct(
        ResourceType|string|null $resourceType = null,
        public readonly ?string $resourceArn = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof ResourceType ? $resourceType : ResourceType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::tenantResource();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_TYPE = $m[0];
        self::$SCHEMA_RESOURCE_ARN = $m[1];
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
        if (isset($this->resourceArn)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ARN, $this->resourceArn, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceType,
            1 => $this->resourceArn,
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
            $this->resourceArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
