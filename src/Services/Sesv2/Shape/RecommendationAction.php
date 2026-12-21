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
 * The change that Amazon SES proposes to fix a recommendation.
 */
final class RecommendationAction implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#RecommendationAction';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ACTION_TYPE;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_REVERSIBILITY;

    public readonly ?RecommendationActionType $actionType;
    public readonly ?RecommendationActionStatus $status;
    public readonly ?RecommendationActionReversibility $reversibility;

    /**
     * @param ?string $description A description of the proposed change.
     * @param ?RecommendationActionType $actionType Amazon SES returns SES_MANAGED for changes it can make. CUSTOMER_MANAGED
     *        is reserved.
     * @param ?RecommendationActionStatus $status The execution status of the action. Amazon SES returns PENDING,
     *        IN_PROGRESS, or SUCCESS. FAILED is reserved. SUCCESS means the action completed. The recommendation becomes
     * FIXED
     *        when its success condition is met. The recommendation's status reflects its lifecycle, including any decision
     * you
     *        record.
     * @param ?RecommendationActionReversibility $reversibility Whether the change itself is reversible. Undo through
     *        UpdateRecommendation is unavailable, including for actions marked REVERSIBLE.
     */
    public function __construct(
        public readonly ?string $description = null,
        RecommendationActionType|string|null $actionType = null,
        RecommendationActionStatus|string|null $status = null,
        RecommendationActionReversibility|string|null $reversibility = null
    ) {
        $this->actionType = $actionType === null || $actionType instanceof RecommendationActionType ? $actionType : RecommendationActionType::fromValue($actionType);
        $this->status = $status === null || $status instanceof RecommendationActionStatus ? $status : RecommendationActionStatus::fromValue($status);
        $this->reversibility = $reversibility === null || $reversibility instanceof RecommendationActionReversibility ? $reversibility : RecommendationActionReversibility::fromValue($reversibility);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::recommendationAction();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_ACTION_TYPE = $m[1];
        self::$SCHEMA_STATUS = $m[2];
        self::$SCHEMA_REVERSIBILITY = $m[3];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 0);
        }
        if (isset($this->actionType)) {
            $serializer->serializeString(self::$SCHEMA_ACTION_TYPE, $this->actionType->value, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 2);
        }
        if (isset($this->reversibility)) {
            $serializer->serializeString(self::$SCHEMA_REVERSIBILITY, $this->reversibility->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->actionType,
            2 => $this->status,
            3 => $this->reversibility,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->description,
            $this->actionType,
            $this->status,
            $this->reversibility
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
