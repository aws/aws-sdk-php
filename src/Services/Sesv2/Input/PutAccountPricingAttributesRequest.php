<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\PricingPlan;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to set the pricing plan for your Amazon SES account.
 */
final class PutAccountPricingAttributesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutAccountPricingAttributesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PLAN;

    public readonly ?PricingPlan $plan;

    /**
     * @param ?PricingPlan $plan The pricing plan to apply to your Amazon SES account. For details about each plan, see
     *        Amazon SES Pricing. Can be one of the following: NONE ESSENTIALS PRO ENTERPRISE
     */
    public function __construct(
        PricingPlan|string|null $plan = null
    ) {
        $this->plan = $plan === null || $plan instanceof PricingPlan ? $plan : PricingPlan::fromValue($plan);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putAccountPricingAttributesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PLAN = $m[0];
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
        if (isset($this->plan)) {
            $serializer->serializeString(self::$SCHEMA_PLAN, $this->plan->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->plan,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->plan
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
