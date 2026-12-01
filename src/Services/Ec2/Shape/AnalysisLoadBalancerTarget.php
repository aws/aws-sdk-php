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
 * Describes a load balancer target.
 */
final class AnalysisLoadBalancerTarget implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AnalysisLoadBalancerTarget';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ADDRESS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_INSTANCE;
    private static Schema $SCHEMA_PORT;

    /**
     * @param ?string $address The IP address.
     * @param ?string $availabilityZone The Availability Zone.
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     * @param ?AnalysisComponent $instance Information about the instance.
     * @param ?int $port The port on which the target is listening.
     */
    public function __construct(
        public readonly ?string $address = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?AnalysisComponent $instance = null,
        public readonly ?int $port = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::analysisLoadBalancerTarget();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ADDRESS = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[2];
        self::$SCHEMA_INSTANCE = $m[3];
        self::$SCHEMA_PORT = $m[4];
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
        if (isset($this->address)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS, $this->address, 0);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 1);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 2);
        }
        if (isset($this->instance)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE, $this->instance, 3);
        }
        if (isset($this->port)) {
            $serializer->serializeInteger(self::$SCHEMA_PORT, $this->port, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->address,
            1 => $this->availabilityZone,
            2 => $this->availabilityZoneId,
            3 => $this->instance,
            4 => $this->port,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->address,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->instance,
            $this->port
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
