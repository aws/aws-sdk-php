<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for CreateVpnConnectionRoute.
 */
final class CreateVpnConnectionRouteRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVpnConnectionRouteRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_VPN_CONNECTION_ID;

    /**
     * @param ?string $destinationCidrBlock The CIDR block associated with the local subnet of the customer network.
     * @param ?string $vpnConnectionId The ID of the VPN connection.
     */
    public function __construct(
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $vpnConnectionId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVpnConnectionRouteRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[0];
        self::$SCHEMA_VPN_CONNECTION_ID = $m[1];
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
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 0);
        }
        if (isset($this->vpnConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_CONNECTION_ID, $this->vpnConnectionId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destinationCidrBlock,
            1 => $this->vpnConnectionId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->destinationCidrBlock,
            $this->vpnConnectionId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
