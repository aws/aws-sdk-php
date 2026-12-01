<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\SupportabilityScore;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetCapacityManagerSupportabilityScoresResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetCapacityManagerSupportabilityScoresResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AGGREGATE_SCORE;
    private static Schema $SCHEMA_CAPACITY_MANAGER_SUPPORTABILITY_SCORES;

    public readonly ?SupportabilityScore $aggregateScore;

    /**
     * @param ?SupportabilityScore $aggregateScore The score for all instance type and Availability Zone combinations in the
     *        request together. A high aggregate score with lower individual scores means that no single combination can
     * support
     *        the full request, but the combinations together can.
     * @param list<\Aws\Services\Ec2\Shape\CapacityManagerSupportabilityScore>|null $capacityManagerSupportabilityScores
     */
    public function __construct(
        SupportabilityScore|string|null $aggregateScore = null,
        public readonly ?array $capacityManagerSupportabilityScores = null
    ) {
        $this->aggregateScore = $aggregateScore === null || $aggregateScore instanceof SupportabilityScore ? $aggregateScore : SupportabilityScore::fromValue($aggregateScore);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCapacityManagerSupportabilityScoresResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AGGREGATE_SCORE = $m[0];
        self::$SCHEMA_CAPACITY_MANAGER_SUPPORTABILITY_SCORES = $m[1];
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
        if (isset($this->aggregateScore)) {
            $serializer->serializeString(self::$SCHEMA_AGGREGATE_SCORE, $this->aggregateScore->value, 0);
        }
        if (isset($this->capacityManagerSupportabilityScores)) {
            $serializer->serializeList(self::$SCHEMA_CAPACITY_MANAGER_SUPPORTABILITY_SCORES, $this->capacityManagerSupportabilityScores, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->aggregateScore,
            1 => $this->capacityManagerSupportabilityScores,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->aggregateScore,
            $this->capacityManagerSupportabilityScores
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
