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
 * Contains the confidence threshold settings for Auto Validation.
 */
final class SuppressionConfidenceThreshold implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressionConfidenceThreshold';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIDENCE_VERDICT_THRESHOLD;

    public readonly ?SuppressionConfidenceVerdictThreshold $confidenceVerdictThreshold;

    /**
     * @param ?SuppressionConfidenceVerdictThreshold $confidenceVerdictThreshold The confidence level threshold for
     *        suppression decisions.
     */
    public function __construct(
        SuppressionConfidenceVerdictThreshold|string|null $confidenceVerdictThreshold = null
    ) {
        $this->confidenceVerdictThreshold = $confidenceVerdictThreshold === null || $confidenceVerdictThreshold instanceof SuppressionConfidenceVerdictThreshold ? $confidenceVerdictThreshold : SuppressionConfidenceVerdictThreshold::fromValue($confidenceVerdictThreshold);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::suppressionConfidenceThreshold();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIDENCE_VERDICT_THRESHOLD = $m[0];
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
        if (isset($this->confidenceVerdictThreshold)) {
            $serializer->serializeString(self::$SCHEMA_CONFIDENCE_VERDICT_THRESHOLD, $this->confidenceVerdictThreshold->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->confidenceVerdictThreshold,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->confidenceVerdictThreshold
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
