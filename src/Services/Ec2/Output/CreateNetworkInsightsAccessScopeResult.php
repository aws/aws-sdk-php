<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\NetworkInsightsAccessScope;
use Aws\Services\Ec2\Shape\NetworkInsightsAccessScopeContent;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateNetworkInsightsAccessScopeResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateNetworkInsightsAccessScopeResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_CONTENT;

    /**
     * @param ?NetworkInsightsAccessScope $networkInsightsAccessScope The Network Access Scope.
     * @param ?NetworkInsightsAccessScopeContent $networkInsightsAccessScopeContent The Network Access Scope content.
     */
    public function __construct(
        public readonly ?NetworkInsightsAccessScope $networkInsightsAccessScope = null,
        public readonly ?NetworkInsightsAccessScopeContent $networkInsightsAccessScopeContent = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createNetworkInsightsAccessScopeResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE = $m[0];
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_CONTENT = $m[1];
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
        if (isset($this->networkInsightsAccessScope)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE, $this->networkInsightsAccessScope, 0);
        }
        if (isset($this->networkInsightsAccessScopeContent)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_CONTENT, $this->networkInsightsAccessScopeContent, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsAccessScope,
            1 => $this->networkInsightsAccessScopeContent,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInsightsAccessScope,
            $this->networkInsightsAccessScopeContent
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
