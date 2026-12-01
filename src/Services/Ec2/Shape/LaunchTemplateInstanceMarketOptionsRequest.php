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
 * The market (purchasing) option for the instances.
 */
final class LaunchTemplateInstanceMarketOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateInstanceMarketOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MARKET_TYPE;
    private static Schema $SCHEMA_SPOT_OPTIONS;

    public readonly ?MarketType $marketType;

    /**
     * @param ?MarketType $marketType The market type.
     * @param ?LaunchTemplateSpotMarketOptionsRequest $spotOptions The options for Spot Instances.
     */
    public function __construct(
        MarketType|string|null $marketType = null,
        public readonly ?LaunchTemplateSpotMarketOptionsRequest $spotOptions = null
    ) {
        $this->marketType = $marketType === null || $marketType instanceof MarketType ? $marketType : MarketType::fromValue($marketType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchTemplateInstanceMarketOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MARKET_TYPE = $m[0];
        self::$SCHEMA_SPOT_OPTIONS = $m[1];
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
        if (isset($this->marketType)) {
            $serializer->serializeString(self::$SCHEMA_MARKET_TYPE, $this->marketType->value, 0);
        }
        if (isset($this->spotOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_SPOT_OPTIONS, $this->spotOptions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->marketType,
            1 => $this->spotOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->marketType,
            $this->spotOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
