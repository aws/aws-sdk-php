<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VpnTunnelBandwidth;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpnConnectionOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpnConnectionOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPN_CONNECTION_ID;
    private static Schema $SCHEMA_LOCAL_IPV4_NETWORK_CIDR;
    private static Schema $SCHEMA_REMOTE_IPV4_NETWORK_CIDR;
    private static Schema $SCHEMA_LOCAL_IPV6_NETWORK_CIDR;
    private static Schema $SCHEMA_REMOTE_IPV6_NETWORK_CIDR;
    private static Schema $SCHEMA_TUNNEL_BANDWIDTH;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?VpnTunnelBandwidth $tunnelBandwidth;

    /**
     * @param ?string $vpnConnectionId The ID of the Site-to-Site VPN connection.
     * @param ?string $localIpv4NetworkCidr The IPv4 CIDR on the customer gateway (on-premises) side of the VPN connection.
     *        Default: 0.0.0.0/0
     * @param ?string $remoteIpv4NetworkCidr The IPv4 CIDR on the Amazon Web Services side of the VPN connection. Default:
     *        0.0.0.0/0
     * @param ?string $localIpv6NetworkCidr The IPv6 CIDR on the customer gateway (on-premises) side of the VPN connection.
     *        Default: ::/0
     * @param ?string $remoteIpv6NetworkCidr The IPv6 CIDR on the Amazon Web Services side of the VPN connection. Default:
     *        ::/0
     * @param ?VpnTunnelBandwidth $tunnelBandwidth The desired bandwidth specification for the VPN connection. standard
     *        supports up to 1.25 Gbps per tunnel, while large supports up to 5 Gbps per tunnel. Large bandwidth is only
     * available
     *        for VPN connections attached to a transit gateway or to Cloud WAN. The default value is standard.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $vpnConnectionId = null,
        public readonly ?string $localIpv4NetworkCidr = null,
        public readonly ?string $remoteIpv4NetworkCidr = null,
        public readonly ?string $localIpv6NetworkCidr = null,
        public readonly ?string $remoteIpv6NetworkCidr = null,
        VpnTunnelBandwidth|string|null $tunnelBandwidth = null,
        public readonly ?bool $dryRun = null
    ) {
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
        $s = Schemas::modifyVpnConnectionOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPN_CONNECTION_ID = $m[0];
        self::$SCHEMA_LOCAL_IPV4_NETWORK_CIDR = $m[1];
        self::$SCHEMA_REMOTE_IPV4_NETWORK_CIDR = $m[2];
        self::$SCHEMA_LOCAL_IPV6_NETWORK_CIDR = $m[3];
        self::$SCHEMA_REMOTE_IPV6_NETWORK_CIDR = $m[4];
        self::$SCHEMA_TUNNEL_BANDWIDTH = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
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
        if (isset($this->localIpv4NetworkCidr)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_IPV4_NETWORK_CIDR, $this->localIpv4NetworkCidr, 1);
        }
        if (isset($this->remoteIpv4NetworkCidr)) {
            $serializer->serializeString(self::$SCHEMA_REMOTE_IPV4_NETWORK_CIDR, $this->remoteIpv4NetworkCidr, 2);
        }
        if (isset($this->localIpv6NetworkCidr)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_IPV6_NETWORK_CIDR, $this->localIpv6NetworkCidr, 3);
        }
        if (isset($this->remoteIpv6NetworkCidr)) {
            $serializer->serializeString(self::$SCHEMA_REMOTE_IPV6_NETWORK_CIDR, $this->remoteIpv6NetworkCidr, 4);
        }
        if (isset($this->tunnelBandwidth)) {
            $serializer->serializeString(self::$SCHEMA_TUNNEL_BANDWIDTH, $this->tunnelBandwidth->value, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpnConnectionId,
            1 => $this->localIpv4NetworkCidr,
            2 => $this->remoteIpv4NetworkCidr,
            3 => $this->localIpv6NetworkCidr,
            4 => $this->remoteIpv6NetworkCidr,
            5 => $this->tunnelBandwidth,
            6 => $this->dryRun,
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
            $this->localIpv4NetworkCidr,
            $this->remoteIpv4NetworkCidr,
            $this->localIpv6NetworkCidr,
            $this->remoteIpv6NetworkCidr,
            $this->tunnelBandwidth,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
