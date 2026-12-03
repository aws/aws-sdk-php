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
 * A structure that contains information about a tenant associated with a resource.
 */
final class ResourceTenantMetadata implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ResourceTenantMetadata';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TENANT_NAME;
    private static Schema $SCHEMA_TENANT_ID;
    private static Schema $SCHEMA_RESOURCE_ARN;
    private static Schema $SCHEMA_ASSOCIATED_TIMESTAMP;

    /**
     * @param ?string $tenantName The name of the tenant associated with the resource.
     * @param ?string $tenantId A unique identifier for the tenant associated with the resource.
     * @param ?string $resourceArn The Amazon Resource Name (ARN) of the resource.
     * @param ?float $associatedTimestamp The date and time when the resource was associated with the tenant.
     */
    public function __construct(
        public readonly ?string $tenantName = null,
        public readonly ?string $tenantId = null,
        public readonly ?string $resourceArn = null,
        public readonly ?float $associatedTimestamp = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::resourceTenantMetadata();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TENANT_NAME = $m[0];
        self::$SCHEMA_TENANT_ID = $m[1];
        self::$SCHEMA_RESOURCE_ARN = $m[2];
        self::$SCHEMA_ASSOCIATED_TIMESTAMP = $m[3];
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
        if (isset($this->tenantName)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_NAME, $this->tenantName, 0);
        }
        if (isset($this->tenantId)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_ID, $this->tenantId, 1);
        }
        if (isset($this->resourceArn)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ARN, $this->resourceArn, 2);
        }
        if (isset($this->associatedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ASSOCIATED_TIMESTAMP, $this->associatedTimestamp, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tenantName,
            1 => $this->tenantId,
            2 => $this->resourceArn,
            3 => $this->associatedTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->tenantName,
            $this->tenantId,
            $this->resourceArn,
            $this->associatedTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
