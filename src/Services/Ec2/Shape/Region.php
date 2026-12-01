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
 * Describes a Region.
 */
final class Region implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Region';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPT_IN_STATUS;
    private static Schema $SCHEMA_GEOGRAPHY;
    private static Schema $SCHEMA_REGION_NAME;
    private static Schema $SCHEMA_ENDPOINT;

    /**
     * @param ?string $optInStatus The Region opt-in status. The possible values are opt-in-not-required, opted-in, and
     *        not-opted-in.
     * @param list<\Aws\Services\Ec2\Shape\RegionGeography>|null $geography
     * @param ?string $regionName The name of the Region.
     * @param ?string $endpoint The Region service endpoint.
     */
    public function __construct(
        public readonly ?string $optInStatus = null,
        public readonly ?array $geography = null,
        public readonly ?string $regionName = null,
        public readonly ?string $endpoint = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::region();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPT_IN_STATUS = $m[0];
        self::$SCHEMA_GEOGRAPHY = $m[1];
        self::$SCHEMA_REGION_NAME = $m[2];
        self::$SCHEMA_ENDPOINT = $m[3];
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
        if (isset($this->optInStatus)) {
            $serializer->serializeString(self::$SCHEMA_OPT_IN_STATUS, $this->optInStatus, 0);
        }
        if (isset($this->geography)) {
            $serializer->serializeList(self::$SCHEMA_GEOGRAPHY, $this->geography, 1);
        }
        if (isset($this->regionName)) {
            $serializer->serializeString(self::$SCHEMA_REGION_NAME, $this->regionName, 2);
        }
        if (isset($this->endpoint)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT, $this->endpoint, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->optInStatus,
            1 => $this->geography,
            2 => $this->regionName,
            3 => $this->endpoint,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->optInStatus,
            $this->geography,
            $this->regionName,
            $this->endpoint
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
