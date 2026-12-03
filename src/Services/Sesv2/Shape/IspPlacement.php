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
 * An object that describes how email sent during the predictive inbox placement test was handled by a certain email
 * provider.
 */
final class IspPlacement implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#IspPlacement';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ISP_NAME;
    private static Schema $SCHEMA_PLACEMENT_STATISTICS;

    /**
     * @param ?string $ispName The name of the email provider that the inbox placement data applies to.
     * @param ?PlacementStatistics $placementStatistics An object that contains inbox placement metrics for a specific email
     *        provider.
     */
    public function __construct(
        public readonly ?string $ispName = null,
        public readonly ?PlacementStatistics $placementStatistics = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ispPlacement();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ISP_NAME = $m[0];
        self::$SCHEMA_PLACEMENT_STATISTICS = $m[1];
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
        if (isset($this->ispName)) {
            $serializer->serializeString(self::$SCHEMA_ISP_NAME, $this->ispName, 0);
        }
        if (isset($this->placementStatistics)) {
            $serializer->serializeStruct(self::$SCHEMA_PLACEMENT_STATISTICS, $this->placementStatistics, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ispName,
            1 => $this->placementStatistics,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ispName,
            $this->placementStatistics
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
