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
 * Describes a supported Region.
 */
final class SupportedRegionDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SupportedRegionDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REGION;
    private static Schema $SCHEMA_SERVICE_STATE;

    /**
     * @param ?string $region The Region code.
     * @param ?string $serviceState The service state. The possible values are Pending, Available, Deleting, Deleted,
     *        Failed, and Closed.
     */
    public function __construct(
        public readonly ?string $region = null,
        public readonly ?string $serviceState = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::supportedRegionDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REGION = $m[0];
        self::$SCHEMA_SERVICE_STATE = $m[1];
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
        if (isset($this->region)) {
            $serializer->serializeString(self::$SCHEMA_REGION, $this->region, 0);
        }
        if (isset($this->serviceState)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_STATE, $this->serviceState, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->region,
            1 => $this->serviceState,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->region,
            $this->serviceState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
