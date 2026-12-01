<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TransitGatewayMeteringPolicyEntry;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateTransitGatewayMeteringPolicyEntryResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateTransitGatewayMeteringPolicyEntryResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ENTRY;

    /**
     * @param ?TransitGatewayMeteringPolicyEntry $transitGatewayMeteringPolicyEntry Information about the created transit
     *        gateway metering policy entry.
     */
    public function __construct(
        public readonly ?TransitGatewayMeteringPolicyEntry $transitGatewayMeteringPolicyEntry = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTransitGatewayMeteringPolicyEntryResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ENTRY = $m[0];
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
        if (isset($this->transitGatewayMeteringPolicyEntry)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_METERING_POLICY_ENTRY, $this->transitGatewayMeteringPolicyEntry, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayMeteringPolicyEntry,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayMeteringPolicyEntry
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
