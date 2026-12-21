<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\RecommendationDecision;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to record your decision on a recommendation. You must specify Status. Omitting it returns
 * BadRequestException.
 */
final class UpdateRecommendationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#UpdateRecommendationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RECOMMENDATION_ID;
    private static Schema $SCHEMA_STATUS;

    public readonly ?RecommendationDecision $status;

    /**
     * @param ?string $recommendationId The ID of the recommendation that you decide on.
     * @param ?RecommendationDecision $status Your decision. Specify ACCEPTED or REJECTED. Omitting Status returns
     *        BadRequestException. REVERTED is reserved. Sending it for an existing action returns ConflictException.
     */
    public function __construct(
        public readonly ?string $recommendationId = null,
        RecommendationDecision|string|null $status = null
    ) {
        $this->status = $status === null || $status instanceof RecommendationDecision ? $status : RecommendationDecision::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateRecommendationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RECOMMENDATION_ID = $m[0];
        self::$SCHEMA_STATUS = $m[1];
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
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->recommendationId,
            1 => $this->status,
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
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
