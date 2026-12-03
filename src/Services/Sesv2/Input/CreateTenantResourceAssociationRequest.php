<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to associate a resource with a tenant. Resources can be email identities, configuration sets, or
 * email templates. When you associate a resource with a tenant, you can use that resource when sending emails on behalf
 * of that tenant.
 */
final class CreateTenantResourceAssociationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateTenantResourceAssociationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TENANT_NAME;
    private static Schema $SCHEMA_RESOURCE_ARN;

    /**
     * @param ?string $tenantName The name of the tenant to associate the resource with.
     * @param ?string $resourceArn The Amazon Resource Name (ARN) of the resource to associate with the tenant.
     */
    public function __construct(
        public readonly ?string $tenantName = null,
        public readonly ?string $resourceArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTenantResourceAssociationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TENANT_NAME = $m[0];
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
        if (isset($this->tenantName)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_NAME, $this->tenantName, 0);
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
            0 => $this->tenantName,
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
            $this->tenantName,
            $this->resourceArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
