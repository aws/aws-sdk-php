<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\MaintenanceDetails;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetVpnTunnelReplacementStatusResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetVpnTunnelReplacementStatusResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPN_CONNECTION_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_CUSTOMER_GATEWAY_ID;
    private static Schema $SCHEMA_VPN_GATEWAY_ID;
    private static Schema $SCHEMA_VPN_TUNNEL_OUTSIDE_IP_ADDRESS;
    private static Schema $SCHEMA_MAINTENANCE_DETAILS;

    /**
     * @param ?string $vpnConnectionId The ID of the Site-to-Site VPN connection.
     * @param ?string $transitGatewayId The ID of the transit gateway associated with the VPN connection.
     * @param ?string $customerGatewayId The ID of the customer gateway.
     * @param ?string $vpnGatewayId The ID of the virtual private gateway.
     * @param ?string $vpnTunnelOutsideIpAddress The external IP address of the VPN tunnel.
     * @param ?MaintenanceDetails $maintenanceDetails Get details of pending tunnel endpoint maintenance.
     */
    public function __construct(
        public readonly ?string $vpnConnectionId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $customerGatewayId = null,
        public readonly ?string $vpnGatewayId = null,
        public readonly ?string $vpnTunnelOutsideIpAddress = null,
        public readonly ?MaintenanceDetails $maintenanceDetails = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getVpnTunnelReplacementStatusResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPN_CONNECTION_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_CUSTOMER_GATEWAY_ID = $m[2];
        self::$SCHEMA_VPN_GATEWAY_ID = $m[3];
        self::$SCHEMA_VPN_TUNNEL_OUTSIDE_IP_ADDRESS = $m[4];
        self::$SCHEMA_MAINTENANCE_DETAILS = $m[5];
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
        if (isset($this->vpnConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_CONNECTION_ID, $this->vpnConnectionId, 0);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 1);
        }
        if (isset($this->customerGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_GATEWAY_ID, $this->customerGatewayId, 2);
        }
        if (isset($this->vpnGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_GATEWAY_ID, $this->vpnGatewayId, 3);
        }
        if (isset($this->vpnTunnelOutsideIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_VPN_TUNNEL_OUTSIDE_IP_ADDRESS, $this->vpnTunnelOutsideIpAddress, 4);
        }
        if (isset($this->maintenanceDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_MAINTENANCE_DETAILS, $this->maintenanceDetails, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpnConnectionId,
            1 => $this->transitGatewayId,
            2 => $this->customerGatewayId,
            3 => $this->vpnGatewayId,
            4 => $this->vpnTunnelOutsideIpAddress,
            5 => $this->maintenanceDetails,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpnConnectionId,
            $this->transitGatewayId,
            $this->customerGatewayId,
            $this->vpnGatewayId,
            $this->vpnTunnelOutsideIpAddress,
            $this->maintenanceDetails
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
