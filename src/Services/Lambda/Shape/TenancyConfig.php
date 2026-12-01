<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Specifies the tenant isolation mode configuration for a Lambda function. This allows you to configure specific tenant
 * isolation strategies for your function invocations. Tenant isolation configuration cannot be modified after function
 * creation.
 */
final class TenancyConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#TenancyConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TENANT_ISOLATION_MODE;

    public readonly ?TenantIsolationMode $tenantIsolationMode;

    /**
     * @param ?TenantIsolationMode $tenantIsolationMode Tenant isolation mode allows for invocation to be sent to a
     *        corresponding execution environment dedicated to a specific tenant ID.
     */
    public function __construct(
        TenantIsolationMode|string|null $tenantIsolationMode = null
    ) {
        $this->tenantIsolationMode = $tenantIsolationMode === null || $tenantIsolationMode instanceof TenantIsolationMode ? $tenantIsolationMode : TenantIsolationMode::fromValue($tenantIsolationMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::tenancyConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TENANT_ISOLATION_MODE = $m[0];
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
        if (isset($this->tenantIsolationMode)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_ISOLATION_MODE, $this->tenantIsolationMode->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tenantIsolationMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->tenantIsolationMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
