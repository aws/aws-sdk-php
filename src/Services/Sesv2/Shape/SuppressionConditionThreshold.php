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
 * Contains Auto Validation settings, allowing you to suppress sending to specific destination(s) if they do not meet
 * required threshold. For details on Auto Validation, see Auto Validation.
 */
final class SuppressionConditionThreshold implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressionConditionThreshold';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONDITION_THRESHOLD_ENABLED;
    private static Schema $SCHEMA_OVERALL_CONFIDENCE_THRESHOLD;

    public readonly ?FeatureStatus $conditionThresholdEnabled;

    /**
     * @param ?FeatureStatus $conditionThresholdEnabled Indicates whether Auto Validation is enabled for suppression. Set to
     *        ENABLED to enable the Auto Validation feature, or set to DISABLED to disable it.
     * @param ?SuppressionConfidenceThreshold $overallConfidenceThreshold The overall confidence threshold used to determine
     *        suppression decisions.
     */
    public function __construct(
        FeatureStatus|string|null $conditionThresholdEnabled = null,
        public readonly ?SuppressionConfidenceThreshold $overallConfidenceThreshold = null
    ) {
        $this->conditionThresholdEnabled = $conditionThresholdEnabled === null || $conditionThresholdEnabled instanceof FeatureStatus ? $conditionThresholdEnabled : FeatureStatus::fromValue($conditionThresholdEnabled);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::suppressionConditionThreshold();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONDITION_THRESHOLD_ENABLED = $m[0];
        self::$SCHEMA_OVERALL_CONFIDENCE_THRESHOLD = $m[1];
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
        if (isset($this->conditionThresholdEnabled)) {
            $serializer->serializeString(self::$SCHEMA_CONDITION_THRESHOLD_ENABLED, $this->conditionThresholdEnabled->value, 0);
        }
        if (isset($this->overallConfidenceThreshold)) {
            $serializer->serializeStruct(self::$SCHEMA_OVERALL_CONFIDENCE_THRESHOLD, $this->overallConfidenceThreshold, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->conditionThresholdEnabled,
            1 => $this->overallConfidenceThreshold,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->conditionThresholdEnabled,
            $this->overallConfidenceThreshold
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
