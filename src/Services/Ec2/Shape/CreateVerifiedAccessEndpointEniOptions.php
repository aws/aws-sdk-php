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
 * Describes the network interface options when creating an Amazon Web Services Verified Access endpoint using the
 * network-interface type.
 */
final class CreateVerifiedAccessEndpointEniOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVerifiedAccessEndpointEniOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_PORT;
    private static Schema $SCHEMA_PORT_RANGES;

    public readonly ?VerifiedAccessEndpointProtocol $protocol;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?VerifiedAccessEndpointProtocol $protocol The IP protocol.
     * @param ?int $port The IP port number.
     * @param list<\Aws\Services\Ec2\Shape\CreateVerifiedAccessEndpointPortRange>|null $portRanges
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        VerifiedAccessEndpointProtocol|string|null $protocol = null,
        public readonly ?int $port = null,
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
        $s = Schemas::createVerifiedAccessEndpointEniOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_PROTOCOL = $m[1];
        self::$SCHEMA_PORT = $m[2];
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
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 0);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol->value, 1);
        }
        if (isset($this->port)) {
            $serializer->serializeInteger(self::$SCHEMA_PORT, $this->port, 2);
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
            0 => $this->networkInterfaceId,
            1 => $this->protocol,
            2 => $this->port,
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
            $this->networkInterfaceId,
            $this->protocol,
            $this->port,
            $this->portRanges
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
