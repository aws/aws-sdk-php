<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DisableOrganizationLevelResourcesResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#DisableOrganizationLevelResourcesResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ORGANIZATION_ID;
    private static Schema $SCHEMA_ENABLED_FEATURES;

    /**
     * @param ?string $organizationId The unique identifier (ID) of the organization that the calling account belongs to.
     * @param list<\Aws\Services\Iam\Shape\FeatureType>|null $enabledFeatures
     */
    public function __construct(
        public readonly ?string $organizationId = null,
        public readonly ?array $enabledFeatures = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disableOrganizationLevelResourcesResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ORGANIZATION_ID = $m[0];
        self::$SCHEMA_ENABLED_FEATURES = $m[1];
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
        if (isset($this->organizationId)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATION_ID, $this->organizationId, 0);
        }
        if (isset($this->enabledFeatures)) {
            $serializer->serializeList(self::$SCHEMA_ENABLED_FEATURES, $this->enabledFeatures, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->organizationId,
            1 => $this->enabledFeatures,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->organizationId,
            $this->enabledFeatures
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
