<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\TenantSuppressionAttributes;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to create a tenant. Tenants are logical containers that group related SES resources together.
 * Each tenant can have its own set of resources like email identities, configuration sets, and templates, along with
 * reputation metrics and sending status. This helps isolate and manage email sending for different customers or
 * business units within your Amazon SES API v2 account.
 */
final class CreateTenantRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateTenantRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TENANT_NAME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SUPPRESSION_ATTRIBUTES;

    /**
     * @param ?string $tenantName The name of the tenant to create. The name can contain up to 64 alphanumeric characters,
     *        including letters, numbers, hyphens (-) and underscores (_) only.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     * @param ?TenantSuppressionAttributes $suppressionAttributes An object that contains information about the suppression
     *        list preferences for the tenant. Use this to configure tenant-level suppression at creation time.
     */
    public function __construct(
        public readonly ?string $tenantName = null,
        public readonly ?array $tags = null,
        public readonly ?TenantSuppressionAttributes $suppressionAttributes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTenantRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TENANT_NAME = $m[0];
        self::$SCHEMA_TAGS = $m[1];
        self::$SCHEMA_SUPPRESSION_ATTRIBUTES = $m[2];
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
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 1);
        }
        if (isset($this->suppressionAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_SUPPRESSION_ATTRIBUTES, $this->suppressionAttributes, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tenantName,
            1 => $this->tags,
            2 => $this->suppressionAttributes,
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
            $this->tags,
            $this->suppressionAttributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
