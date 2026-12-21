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
 * Details about a recommendation, including its deliverability category, success condition, and proposed action.
 */
final class RecommendationDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#RecommendationDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RECOMMENDATION_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_TITLE;
    private static Schema $SCHEMA_RESOURCE_ARN;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_IMPACT;
    private static Schema $SCHEMA_VITAL;
    private static Schema $SCHEMA_SUCCESS_CONDITION;
    private static Schema $SCHEMA_CREATED_TIMESTAMP;
    private static Schema $SCHEMA_LAST_UPDATED_TIMESTAMP;
    private static Schema $SCHEMA_ACTION;

    public readonly ?RecommendationStatus $status;
    public readonly ?RecommendationType $type;
    public readonly ?RecommendationImpact $impact;
    public readonly ?HealthVitalName $vital;

    /**
     * @param ?string $recommendationId The ID of the recommendation.
     * @param ?RecommendationStatus $status The status of the recommendation.
     * @param ?string $title A one-line summary of the recommendation.
     * @param ?string $resourceArn The optional ARN of the resource affected by the recommendation.
     * @param ?RecommendationType $type The recommendation type.
     * @param ?string $description A description of the problem and how to address it.
     * @param ?RecommendationImpact $impact How much the problem affects your sending: NONE, LOW, MEDIUM, HIGH, or CRITICAL.
     * @param ?HealthVitalName $vital The aspect of email deliverability that the recommendation concerns: READINESS,
     *        DELIVERY, or ENGAGEMENT.
     * @param ?string $successCondition The condition that must be met for Amazon SES to mark the recommendation FIXED.
     * @param ?float $createdTimestamp The time when Amazon SES first found the problem.
     * @param ?float $lastUpdatedTimestamp The time when the recommendation last changed.
     * @param ?RecommendationAction $action The optional change that Amazon SES proposes to fix the recommendation.
     */
    public function __construct(
        public readonly ?string $recommendationId = null,
        RecommendationStatus|string|null $status = null,
        public readonly ?string $title = null,
        public readonly ?string $resourceArn = null,
        RecommendationType|string|null $type = null,
        public readonly ?string $description = null,
        RecommendationImpact|string|null $impact = null,
        HealthVitalName|string|null $vital = null,
        public readonly ?string $successCondition = null,
        public readonly ?float $createdTimestamp = null,
        public readonly ?float $lastUpdatedTimestamp = null,
        public readonly ?RecommendationAction $action = null
    ) {
        $this->status = $status === null || $status instanceof RecommendationStatus ? $status : RecommendationStatus::fromValue($status);
        $this->type = $type === null || $type instanceof RecommendationType ? $type : RecommendationType::fromValue($type);
        $this->impact = $impact === null || $impact instanceof RecommendationImpact ? $impact : RecommendationImpact::fromValue($impact);
        $this->vital = $vital === null || $vital instanceof HealthVitalName ? $vital : HealthVitalName::fromValue($vital);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::recommendationDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RECOMMENDATION_ID = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_TITLE = $m[2];
        self::$SCHEMA_RESOURCE_ARN = $m[3];
        self::$SCHEMA_TYPE = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_IMPACT = $m[6];
        self::$SCHEMA_VITAL = $m[7];
        self::$SCHEMA_SUCCESS_CONDITION = $m[8];
        self::$SCHEMA_CREATED_TIMESTAMP = $m[9];
        self::$SCHEMA_LAST_UPDATED_TIMESTAMP = $m[10];
        self::$SCHEMA_ACTION = $m[11];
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
        if (isset($this->recommendationId)) {
            $serializer->serializeString(self::$SCHEMA_RECOMMENDATION_ID, $this->recommendationId, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->title)) {
            $serializer->serializeString(self::$SCHEMA_TITLE, $this->title, 2);
        }
        if (isset($this->resourceArn)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ARN, $this->resourceArn, 3);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
        if (isset($this->impact)) {
            $serializer->serializeString(self::$SCHEMA_IMPACT, $this->impact->value, 6);
        }
        if (isset($this->vital)) {
            $serializer->serializeString(self::$SCHEMA_VITAL, $this->vital->value, 7);
        }
        if (isset($this->successCondition)) {
            $serializer->serializeString(self::$SCHEMA_SUCCESS_CONDITION, $this->successCondition, 8);
        }
        if (isset($this->createdTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_TIMESTAMP, $this->createdTimestamp, 9);
        }
        if (isset($this->lastUpdatedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATED_TIMESTAMP, $this->lastUpdatedTimestamp, 10);
        }
        if (isset($this->action)) {
            $serializer->serializeStruct(self::$SCHEMA_ACTION, $this->action, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->recommendationId,
            1 => $this->status,
            2 => $this->title,
            3 => $this->resourceArn,
            4 => $this->type,
            5 => $this->description,
            6 => $this->impact,
            7 => $this->vital,
            8 => $this->successCondition,
            9 => $this->createdTimestamp,
            10 => $this->lastUpdatedTimestamp,
            11 => $this->action,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->recommendationId,
            $this->status,
            $this->title,
            $this->resourceArn,
            $this->type,
            $this->description,
            $this->impact,
            $this->vital,
            $this->successCondition,
            $this->createdTimestamp,
            $this->lastUpdatedTimestamp,
            $this->action
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
