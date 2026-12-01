<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TransitGatewayMulticastDeregisteredGroupSources;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DeregisterTransitGatewayMulticastGroupSourcesResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeregisterTransitGatewayMulticastGroupSourcesResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEREGISTERED_MULTICAST_GROUP_SOURCES;

    /**
     * @param ?TransitGatewayMulticastDeregisteredGroupSources $deregisteredMulticastGroupSources Information about the
     *        deregistered group sources.
     */
    public function __construct(
        public readonly ?TransitGatewayMulticastDeregisteredGroupSources $deregisteredMulticastGroupSources = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deregisterTransitGatewayMulticastGroupSourcesResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEREGISTERED_MULTICAST_GROUP_SOURCES = $m[0];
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
        if (isset($this->deregisteredMulticastGroupSources)) {
            $serializer->serializeStruct(self::$SCHEMA_DEREGISTERED_MULTICAST_GROUP_SOURCES, $this->deregisteredMulticastGroupSources, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deregisteredMulticastGroupSources,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deregisteredMulticastGroupSources
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
