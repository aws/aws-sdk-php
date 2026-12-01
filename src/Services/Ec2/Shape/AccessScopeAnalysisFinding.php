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
 * Describes a finding for a Network Access Scope.
 */
final class AccessScopeAnalysisFinding implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AccessScopeAnalysisFinding';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ID;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID;
    private static Schema $SCHEMA_FINDING_ID;
    private static Schema $SCHEMA_FINDING_COMPONENTS;

    /**
     * @param ?string $networkInsightsAccessScopeAnalysisId The ID of the Network Access Scope analysis.
     * @param ?string $networkInsightsAccessScopeId The ID of the Network Access Scope.
     * @param ?string $findingId The ID of the finding.
     * @param list<\Aws\Services\Ec2\Shape\PathComponent>|null $findingComponents
     */
    public function __construct(
        public readonly ?string $networkInsightsAccessScopeAnalysisId = null,
        public readonly ?string $networkInsightsAccessScopeId = null,
        public readonly ?string $findingId = null,
        public readonly ?array $findingComponents = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::accessScopeAnalysisFinding();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ID = $m[0];
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID = $m[1];
        self::$SCHEMA_FINDING_ID = $m[2];
        self::$SCHEMA_FINDING_COMPONENTS = $m[3];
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
        if (isset($this->networkInsightsAccessScopeAnalysisId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ID, $this->networkInsightsAccessScopeAnalysisId, 0);
        }
        if (isset($this->networkInsightsAccessScopeId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID, $this->networkInsightsAccessScopeId, 1);
        }
        if (isset($this->findingId)) {
            $serializer->serializeString(self::$SCHEMA_FINDING_ID, $this->findingId, 2);
        }
        if (isset($this->findingComponents)) {
            $serializer->serializeList(self::$SCHEMA_FINDING_COMPONENTS, $this->findingComponents, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsAccessScopeAnalysisId,
            1 => $this->networkInsightsAccessScopeId,
            2 => $this->findingId,
            3 => $this->findingComponents,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInsightsAccessScopeAnalysisId,
            $this->networkInsightsAccessScopeId,
            $this->findingId,
            $this->findingComponents
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
