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
 * Describes the CIDR options for a Verified Access endpoint.
 */
final class CreateVerifiedAccessEndpointCidrOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVerifiedAccessEndpointCidrOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_SUBNET_IDS;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_PORT_RANGES;

    public readonly ?VerifiedAccessEndpointProtocol $protocol;

    /**
     * @param ?VerifiedAccessEndpointProtocol $protocol The protocol.
     * @param list<string>|null $subnetIds
     * @param ?string $cidr The CIDR.
     * @param list<\Aws\Services\Ec2\Shape\CreateVerifiedAccessEndpointPortRange>|null $portRanges
     */
    public function __construct(
        VerifiedAccessEndpointProtocol|string|null $protocol = null,
        public readonly ?array $subnetIds = null,
        public readonly ?string $cidr = null,
        public readonly ?array $portRanges = null
    ) {
        $this->protocol = $protocol === null || $protocol instanceof VerifiedAccessEndpointProtocol ? $protocol : VerifiedAccessEndpointProtocol::fromValue($protocol);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVerifiedAccessEndpointCidrOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PROTOCOL = $m[0];
        self::$SCHEMA_SUBNET_IDS = $m[1];
        self::$SCHEMA_CIDR = $m[2];
        self::$SCHEMA_PORT_RANGES = $m[3];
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
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol->value, 0);
        }
        if (isset($this->subnetIds)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_IDS, $this->subnetIds, 1);
        }
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 2);
        }
        if (isset($this->portRanges)) {
            $serializer->serializeList(self::$SCHEMA_PORT_RANGES, $this->portRanges, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->protocol,
            1 => $this->subnetIds,
            2 => $this->cidr,
            3 => $this->portRanges,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->protocol,
            $this->subnetIds,
            $this->cidr,
            $this->portRanges
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
