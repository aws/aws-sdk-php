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
 * The pricing attributes that apply to your Amazon SES account, including the currently active pricing plan and any
 * scheduled change.
 */
final class PricingAttributes implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PricingAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENT_PLAN;
    private static Schema $SCHEMA_NEXT_PLAN;

    public readonly ?PricingPlan $currentPlan;
    public readonly ?PricingPlan $nextPlan;

    /**
     * @param ?PricingPlan $currentPlan The pricing plan that is currently active on your Amazon SES account.
     * @param ?PricingPlan $nextPlan The pricing plan that will become active at the start of the next monthly cycle, if a
     *        scheduled change has been requested. This field is empty when no scheduled change is pending.
     */
    public function __construct(
        PricingPlan|string|null $currentPlan = null,
        PricingPlan|string|null $nextPlan = null
    ) {
        $this->currentPlan = $currentPlan === null || $currentPlan instanceof PricingPlan ? $currentPlan : PricingPlan::fromValue($currentPlan);
        $this->nextPlan = $nextPlan === null || $nextPlan instanceof PricingPlan ? $nextPlan : PricingPlan::fromValue($nextPlan);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::pricingAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENT_PLAN = $m[0];
        self::$SCHEMA_NEXT_PLAN = $m[1];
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
        if (isset($this->currentPlan)) {
            $serializer->serializeString(self::$SCHEMA_CURRENT_PLAN, $this->currentPlan->value, 0);
        }
        if (isset($this->nextPlan)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_PLAN, $this->nextPlan->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->currentPlan,
            1 => $this->nextPlan,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->currentPlan,
            $this->nextPlan
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
