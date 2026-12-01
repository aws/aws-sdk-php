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
 * Describes the Network Access Scope content.
 */
final class NetworkInsightsAccessScopeContent implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInsightsAccessScopeContent';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID;
    private static Schema $SCHEMA_MATCH_PATHS;
    private static Schema $SCHEMA_EXCLUDE_PATHS;

    /**
     * @param ?string $networkInsightsAccessScopeId The ID of the Network Access Scope.
     * @param list<\Aws\Services\Ec2\Shape\AccessScopePath>|null $matchPaths
     * @param list<\Aws\Services\Ec2\Shape\AccessScopePath>|null $excludePaths
     */
    public function __construct(
        public readonly ?string $networkInsightsAccessScopeId = null,
        public readonly ?array $matchPaths = null,
        public readonly ?array $excludePaths = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkInsightsAccessScopeContent();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID = $m[0];
        self::$SCHEMA_MATCH_PATHS = $m[1];
        self::$SCHEMA_EXCLUDE_PATHS = $m[2];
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
        if (isset($this->networkInsightsAccessScopeId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID, $this->networkInsightsAccessScopeId, 0);
        }
        if (isset($this->matchPaths)) {
            $serializer->serializeList(self::$SCHEMA_MATCH_PATHS, $this->matchPaths, 1);
        }
        if (isset($this->excludePaths)) {
            $serializer->serializeList(self::$SCHEMA_EXCLUDE_PATHS, $this->excludePaths, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsAccessScopeId,
            1 => $this->matchPaths,
            2 => $this->excludePaths,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInsightsAccessScopeId,
            $this->matchPaths,
            $this->excludePaths
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
