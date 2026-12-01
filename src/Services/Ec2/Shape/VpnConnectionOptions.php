<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes VPN connection options.
 */
final class VpnConnectionOptions implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpnConnectionOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENABLE_ACCELERATION;
    private static Schema $SCHEMA_STATIC_ROUTES_ONLY;
    private static Schema $SCHEMA_LOCAL_IPV4_NETWORK_CIDR;
    private static Schema $SCHEMA_REMOTE_IPV4_NETWORK_CIDR;
    private static Schema $SCHEMA_LOCAL_IPV6_NETWORK_CIDR;
    private static Schema $SCHEMA_REMOTE_IPV6_NETWORK_CIDR;
    private static Schema $SCHEMA_OUTSIDE_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_TRANSPORT_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TUNNEL_INSIDE_IP_VERSION;
    private static Schema $SCHEMA_TUNNEL_OPTIONS;
    private static Schema $SCHEMA_TUNNEL_BANDWIDTH;

    public readonly ?TunnelInsideIpVersion $tunnelInsideIpVersion;
    public readonly ?VpnTunnelBandwidth $tunnelBandwidth;

    /**
     * @param ?bool $enableAcceleration Indicates whether acceleration is enabled for the VPN connection.
     * @param ?bool $staticRoutesOnly Indicates whether the VPN connection uses static routes only. Static routes must be
     *        used for devices that don't support BGP.
     * @param ?string $localIpv4NetworkCidr The IPv4 CIDR on the customer gateway (on-premises) side of the VPN connection.
     * @param ?string $remoteIpv4NetworkCidr The IPv4 CIDR on the Amazon Web Services side of the VPN connection.
     * @param ?string $localIpv6NetworkCidr The IPv6 CIDR on the customer gateway (on-premises) side of the VPN connection.
     * @param ?string $remoteIpv6NetworkCidr The IPv6 CIDR on the Amazon Web Services side of the VPN connection.
     * @param ?string $outsideIpAddressType The type of IPv4 address assigned to the outside interface of the customer
     *        gateway. Valid values: PrivateIpv4 | PublicIpv4 | Ipv6 Default: PublicIpv4
     * @param ?string $transportTransitGatewayAttachmentId The transit gateway attachment ID in use for the VPN tunnel.
     * @param ?TunnelInsideIpVersion $tunnelInsideIpVersion Indicates whether the VPN tunnels process IPv4 or IPv6 traffic.
     * @param list<\Aws\Services\Ec2\Shape\TunnelOption>|null $tunnelOptions
     * @param ?VpnTunnelBandwidth $tunnelBandwidth The configured bandwidth for the VPN tunnel. Represents the current
     *        throughput capacity setting for the tunnel connection. standard tunnel bandwidth supports up to 1.25 Gbps per
     * tunnel
     *        while large supports up to 5 Gbps per tunnel. If no tunnel bandwidth was specified for the connection,
     * standard is
     *        used as the default value.
     */
    public function __construct(
        public readonly ?bool $enableAcceleration = null,
        public readonly ?bool $staticRoutesOnly = null,
        public readonly ?string $localIpv4NetworkCidr = null,
        public readonly ?string $remoteIpv4NetworkCidr = null,
        public readonly ?string $localIpv6NetworkCidr = null,
        public readonly ?string $remoteIpv6NetworkCidr = null,
        public readonly ?string $outsideIpAddressType = null,
        public readonly ?string $transportTransitGatewayAttachmentId = null,
        TunnelInsideIpVersion|string|null $tunnelInsideIpVersion = null,
        public readonly ?array $tunnelOptions = null,
        VpnTunnelBandwidth|string|null $tunnelBandwidth = null
    ) {
        $this->tunnelInsideIpVersion = $tunnelInsideIpVersion === null || $tunnelInsideIpVersion instanceof TunnelInsideIpVersion ? $tunnelInsideIpVersion : TunnelInsideIpVersion::fromValue($tunnelInsideIpVersion);
        $this->tunnelBandwidth = $tunnelBandwidth === null || $tunnelBandwidth instanceof VpnTunnelBandwidth ? $tunnelBandwidth : VpnTunnelBandwidth::fromValue($tunnelBandwidth);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpnConnectionOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENABLE_ACCELERATION = $m[0];
        self::$SCHEMA_STATIC_ROUTES_ONLY = $m[1];
        self::$SCHEMA_LOCAL_IPV4_NETWORK_CIDR = $m[2];
        self::$SCHEMA_REMOTE_IPV4_NETWORK_CIDR = $m[3];
        self::$SCHEMA_LOCAL_IPV6_NETWORK_CIDR = $m[4];
        self::$SCHEMA_REMOTE_IPV6_NETWORK_CIDR = $m[5];
        self::$SCHEMA_OUTSIDE_IP_ADDRESS_TYPE = $m[6];
        self::$SCHEMA_TRANSPORT_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[7];
        self::$SCHEMA_TUNNEL_INSIDE_IP_VERSION = $m[8];
        self::$SCHEMA_TUNNEL_OPTIONS = $m[9];
        self::$SCHEMA_TUNNEL_BANDWIDTH = $m[10];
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
        if (isset($this->enableAcceleration)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_ACCELERATION, $this->enableAcceleration, 0);
        }
        if (isset($this->staticRoutesOnly)) {
            $serializer->serializeBoolean(self::$SCHEMA_STATIC_ROUTES_ONLY, $this->staticRoutesOnly, 1);
        }
        if (isset($this->localIpv4NetworkCidr)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_IPV4_NETWORK_CIDR, $this->localIpv4NetworkCidr, 2);
        }
        if (isset($this->remoteIpv4NetworkCidr)) {
            $serializer->serializeString(self::$SCHEMA_REMOTE_IPV4_NETWORK_CIDR, $this->remoteIpv4NetworkCidr, 3);
        }
        if (isset($this->localIpv6NetworkCidr)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_IPV6_NETWORK_CIDR, $this->localIpv6NetworkCidr, 4);
        }
        if (isset($this->remoteIpv6NetworkCidr)) {
            $serializer->serializeString(self::$SCHEMA_REMOTE_IPV6_NETWORK_CIDR, $this->remoteIpv6NetworkCidr, 5);
        }
        if (isset($this->outsideIpAddressType)) {
            $serializer->serializeString(self::$SCHEMA_OUTSIDE_IP_ADDRESS_TYPE, $this->outsideIpAddressType, 6);
        }
        if (isset($this->transportTransitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSPORT_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transportTransitGatewayAttachmentId, 7);
        }
        if (isset($this->tunnelInsideIpVersion)) {
            $serializer->serializeString(self::$SCHEMA_TUNNEL_INSIDE_IP_VERSION, $this->tunnelInsideIpVersion->value, 8);
        }
        if (isset($this->tunnelOptions)) {
            $serializer->serializeList(self::$SCHEMA_TUNNEL_OPTIONS, $this->tunnelOptions, 9);
        }
        if (isset($this->tunnelBandwidth)) {
            $serializer->serializeString(self::$SCHEMA_TUNNEL_BANDWIDTH, $this->tunnelBandwidth->value, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enableAcceleration,
            1 => $this->staticRoutesOnly,
            2 => $this->localIpv4NetworkCidr,
            3 => $this->remoteIpv4NetworkCidr,
            4 => $this->localIpv6NetworkCidr,
            5 => $this->remoteIpv6NetworkCidr,
            6 => $this->outsideIpAddressType,
            7 => $this->transportTransitGatewayAttachmentId,
            8 => $this->tunnelInsideIpVersion,
            9 => $this->tunnelOptions,
            10 => $this->tunnelBandwidth,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enableAcceleration,
            $this->staticRoutesOnly,
            $this->localIpv4NetworkCidr,
            $this->remoteIpv4NetworkCidr,
            $this->localIpv6NetworkCidr,
            $this->remoteIpv6NetworkCidr,
            $this->outsideIpAddressType,
            $this->transportTransitGatewayAttachmentId,
            $this->tunnelInsideIpVersion,
            $this->tunnelOptions,
            $this->tunnelBandwidth
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
