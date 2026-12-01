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
 * Describes a Client VPN endpoint.
 */
final class ClientVpnEndpoint implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClientVpnEndpoint';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_DELETION_TIME;
    private static Schema $SCHEMA_DNS_NAME;
    private static Schema $SCHEMA_CLIENT_CIDR_BLOCK;
    private static Schema $SCHEMA_DNS_SERVERS;
    private static Schema $SCHEMA_SPLIT_TUNNEL;
    private static Schema $SCHEMA_VPN_PROTOCOL;
    private static Schema $SCHEMA_TRANSPORT_PROTOCOL;
    private static Schema $SCHEMA_VPN_PORT;
    private static Schema $SCHEMA_ASSOCIATED_TARGET_NETWORKS;
    private static Schema $SCHEMA_SERVER_CERTIFICATE_ARN;
    private static Schema $SCHEMA_AUTHENTICATION_OPTIONS;
    private static Schema $SCHEMA_CONNECTION_LOG_OPTIONS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SELF_SERVICE_PORTAL_URL;
    private static Schema $SCHEMA_CLIENT_CONNECT_OPTIONS;
    private static Schema $SCHEMA_SESSION_TIMEOUT_HOURS;
    private static Schema $SCHEMA_CLIENT_LOGIN_BANNER_OPTIONS;
    private static Schema $SCHEMA_CLIENT_ROUTE_ENFORCEMENT_OPTIONS;
    private static Schema $SCHEMA_DISCONNECT_ON_SESSION_TIMEOUT;
    private static Schema $SCHEMA_ENDPOINT_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_TRAFFIC_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_CONFIGURATION;
    private static Schema $SCHEMA_DEVICE_POSTURE_OPTIONS;

    public readonly ?VpnProtocol $vpnProtocol;
    public readonly ?TransportProtocol $transportProtocol;
    public readonly ?EndpointIpAddressType $endpointIpAddressType;
    public readonly ?TrafficIpAddressType $trafficIpAddressType;

    /**
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint.
     * @param ?string $description A brief description of the endpoint.
     * @param ?ClientVpnEndpointStatus $status The current state of the Client VPN endpoint.
     * @param ?string $creationTime The date and time the Client VPN endpoint was created.
     * @param ?string $deletionTime The date and time the Client VPN endpoint was deleted, if applicable.
     * @param ?string $dnsName The DNS name to be used by clients when connecting to the Client VPN endpoint.
     * @param ?string $clientCidrBlock The IPv4 address range, in CIDR notation, from which client IP addresses are
     *        assigned.
     * @param list<string>|null $dnsServers
     * @param ?bool $splitTunnel Indicates whether split-tunnel is enabled in the Client VPN endpoint. For information about
     *        split-tunnel VPN endpoints, see Split-Tunnel Client VPN endpoint in the Client VPN Administrator Guide.
     * @param ?VpnProtocol $vpnProtocol The protocol used by the VPN session.
     * @param ?TransportProtocol $transportProtocol The transport protocol used by the Client VPN endpoint.
     * @param ?int $vpnPort The port number for the Client VPN endpoint.
     * @param list<\Aws\Services\Ec2\Shape\AssociatedTargetNetwork>|null $associatedTargetNetworks
     * @param ?string $serverCertificateArn The ARN of the server certificate.
     * @param list<\Aws\Services\Ec2\Shape\ClientVpnAuthentication>|null $authenticationOptions
     * @param ?ConnectionLogResponseOptions $connectionLogOptions Information about the client connection logging options
     *        for the Client VPN endpoint.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param list<string>|null $securityGroupIds
     * @param ?string $vpcId The ID of the VPC.
     * @param ?string $selfServicePortalUrl The URL of the self-service portal.
     * @param ?ClientConnectResponseOptions $clientConnectOptions The options for managing connection authorization for new
     *        client connections.
     * @param ?int $sessionTimeoutHours The maximum VPN session duration time in hours. Valid values: 8 | 10 | 12 | 24
     *        Default value: 24
     * @param ?ClientLoginBannerResponseOptions $clientLoginBannerOptions Options for enabling a customizable text banner
     *        that will be displayed on Amazon Web Services provided clients when a VPN session is established.
     * @param ?ClientRouteEnforcementResponseOptions $clientRouteEnforcementOptions Client route enforcement is a feature of
     *        the Client VPN service that helps enforce administrator defined routes on devices connected through the VPN. T
     * his
     *        feature helps improve your security posture by ensuring that network traffic originating from a connected
     * client is
     *        not inadvertently sent outside the VPN tunnel. Client route enforcement works by monitoring the route table of
     * a
     *        connected device for routing policy changes to the VPN connection. If the feature detects any VPN routing
     * policy
     *        modifications, it will automatically force an update to the route table, reverting it back to the expected
     * route
     *        configurations.
     * @param ?bool $disconnectOnSessionTimeout Indicates whether the client VPN session is disconnected after the maximum
     *        sessionTimeoutHours is reached. If true, users are prompted to reconnect client VPN. If false, client VPN
     * attempts to
     *        reconnect automatically. The default value is true.
     * @param ?EndpointIpAddressType $endpointIpAddressType The IP address type of the Client VPN endpoint. Possible values
     *        are ipv4 for IPv4 addressing only, ipv6 for IPv6 addressing only, or dual-stack for both IPv4 and IPv6
     * addressing.
     * @param ?TrafficIpAddressType $trafficIpAddressType The IP address type of the Client VPN endpoint. Possible values
     *        are either ipv4 for IPv4 addressing only, ipv6 for IPv6 addressing only, or dual-stack for both IPv4 and IPv6
     *        addressing.
     * @param ?TransitGatewayConfigurationDescribeEndpointStructure $transitGatewayConfiguration The Transit Gateway
     *        configuration for the Client VPN endpoint.
     * @param ?DevicePostureResponseOptions $devicePostureOptions The device trust providers configured for the Client VPN
     *        endpoint, if applicable.
     */
    public function __construct(
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?string $description = null,
        public readonly ?ClientVpnEndpointStatus $status = null,
        public readonly ?string $creationTime = null,
        public readonly ?string $deletionTime = null,
        public readonly ?string $dnsName = null,
        public readonly ?string $clientCidrBlock = null,
        public readonly ?array $dnsServers = null,
        public readonly ?bool $splitTunnel = null,
        VpnProtocol|string|null $vpnProtocol = null,
        TransportProtocol|string|null $transportProtocol = null,
        public readonly ?int $vpnPort = null,
        /** @deprecated */
        public readonly ?array $associatedTargetNetworks = null,
        public readonly ?string $serverCertificateArn = null,
        public readonly ?array $authenticationOptions = null,
        public readonly ?ConnectionLogResponseOptions $connectionLogOptions = null,
        public readonly ?array $tags = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $selfServicePortalUrl = null,
        public readonly ?ClientConnectResponseOptions $clientConnectOptions = null,
        public readonly ?int $sessionTimeoutHours = null,
        public readonly ?ClientLoginBannerResponseOptions $clientLoginBannerOptions = null,
        public readonly ?ClientRouteEnforcementResponseOptions $clientRouteEnforcementOptions = null,
        public readonly ?bool $disconnectOnSessionTimeout = null,
        EndpointIpAddressType|string|null $endpointIpAddressType = null,
        TrafficIpAddressType|string|null $trafficIpAddressType = null,
        public readonly ?TransitGatewayConfigurationDescribeEndpointStructure $transitGatewayConfiguration = null,
        public readonly ?DevicePostureResponseOptions $devicePostureOptions = null
    ) {
        $this->vpnProtocol = $vpnProtocol === null || $vpnProtocol instanceof VpnProtocol ? $vpnProtocol : VpnProtocol::fromValue($vpnProtocol);
        $this->transportProtocol = $transportProtocol === null || $transportProtocol instanceof TransportProtocol ? $transportProtocol : TransportProtocol::fromValue($transportProtocol);
        $this->endpointIpAddressType = $endpointIpAddressType === null || $endpointIpAddressType instanceof EndpointIpAddressType ? $endpointIpAddressType : EndpointIpAddressType::fromValue($endpointIpAddressType);
        $this->trafficIpAddressType = $trafficIpAddressType === null || $trafficIpAddressType instanceof TrafficIpAddressType ? $trafficIpAddressType : TrafficIpAddressType::fromValue($trafficIpAddressType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::clientVpnEndpoint();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_STATUS = $m[2];
        self::$SCHEMA_CREATION_TIME = $m[3];
        self::$SCHEMA_DELETION_TIME = $m[4];
        self::$SCHEMA_DNS_NAME = $m[5];
        self::$SCHEMA_CLIENT_CIDR_BLOCK = $m[6];
        self::$SCHEMA_DNS_SERVERS = $m[7];
        self::$SCHEMA_SPLIT_TUNNEL = $m[8];
        self::$SCHEMA_VPN_PROTOCOL = $m[9];
        self::$SCHEMA_TRANSPORT_PROTOCOL = $m[10];
        self::$SCHEMA_VPN_PORT = $m[11];
        self::$SCHEMA_ASSOCIATED_TARGET_NETWORKS = $m[12];
        self::$SCHEMA_SERVER_CERTIFICATE_ARN = $m[13];
        self::$SCHEMA_AUTHENTICATION_OPTIONS = $m[14];
        self::$SCHEMA_CONNECTION_LOG_OPTIONS = $m[15];
        self::$SCHEMA_TAGS = $m[16];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[17];
        self::$SCHEMA_VPC_ID = $m[18];
        self::$SCHEMA_SELF_SERVICE_PORTAL_URL = $m[19];
        self::$SCHEMA_CLIENT_CONNECT_OPTIONS = $m[20];
        self::$SCHEMA_SESSION_TIMEOUT_HOURS = $m[21];
        self::$SCHEMA_CLIENT_LOGIN_BANNER_OPTIONS = $m[22];
        self::$SCHEMA_CLIENT_ROUTE_ENFORCEMENT_OPTIONS = $m[23];
        self::$SCHEMA_DISCONNECT_ON_SESSION_TIMEOUT = $m[24];
        self::$SCHEMA_ENDPOINT_IP_ADDRESS_TYPE = $m[25];
        self::$SCHEMA_TRAFFIC_IP_ADDRESS_TYPE = $m[26];
        self::$SCHEMA_TRANSIT_GATEWAY_CONFIGURATION = $m[27];
        self::$SCHEMA_DEVICE_POSTURE_OPTIONS = $m[28];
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
        if (isset($this->clientVpnEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID, $this->clientVpnEndpointId, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 2);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeString(self::$SCHEMA_CREATION_TIME, $this->creationTime, 3);
        }
        if (isset($this->deletionTime)) {
            $serializer->serializeString(self::$SCHEMA_DELETION_TIME, $this->deletionTime, 4);
        }
        if (isset($this->dnsName)) {
            $serializer->serializeString(self::$SCHEMA_DNS_NAME, $this->dnsName, 5);
        }
        if (isset($this->clientCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_CIDR_BLOCK, $this->clientCidrBlock, 6);
        }
        if (isset($this->dnsServers)) {
            $serializer->serializeList(self::$SCHEMA_DNS_SERVERS, $this->dnsServers, 7);
        }
        if (isset($this->splitTunnel)) {
            $serializer->serializeBoolean(self::$SCHEMA_SPLIT_TUNNEL, $this->splitTunnel, 8);
        }
        if (isset($this->vpnProtocol)) {
            $serializer->serializeString(self::$SCHEMA_VPN_PROTOCOL, $this->vpnProtocol->value, 9);
        }
        if (isset($this->transportProtocol)) {
            $serializer->serializeString(self::$SCHEMA_TRANSPORT_PROTOCOL, $this->transportProtocol->value, 10);
        }
        if (isset($this->vpnPort)) {
            $serializer->serializeInteger(self::$SCHEMA_VPN_PORT, $this->vpnPort, 11);
        }
        if (isset($this->associatedTargetNetworks)) {
            $serializer->serializeList(self::$SCHEMA_ASSOCIATED_TARGET_NETWORKS, $this->associatedTargetNetworks, 12);
        }
        if (isset($this->serverCertificateArn)) {
            $serializer->serializeString(self::$SCHEMA_SERVER_CERTIFICATE_ARN, $this->serverCertificateArn, 13);
        }
        if (isset($this->authenticationOptions)) {
            $serializer->serializeList(self::$SCHEMA_AUTHENTICATION_OPTIONS, $this->authenticationOptions, 14);
        }
        if (isset($this->connectionLogOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECTION_LOG_OPTIONS, $this->connectionLogOptions, 15);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 16);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 17);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 18);
        }
        if (isset($this->selfServicePortalUrl)) {
            $serializer->serializeString(self::$SCHEMA_SELF_SERVICE_PORTAL_URL, $this->selfServicePortalUrl, 19);
        }
        if (isset($this->clientConnectOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_CONNECT_OPTIONS, $this->clientConnectOptions, 20);
        }
        if (isset($this->sessionTimeoutHours)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TIMEOUT_HOURS, $this->sessionTimeoutHours, 21);
        }
        if (isset($this->clientLoginBannerOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_LOGIN_BANNER_OPTIONS, $this->clientLoginBannerOptions, 22);
        }
        if (isset($this->clientRouteEnforcementOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_ROUTE_ENFORCEMENT_OPTIONS, $this->clientRouteEnforcementOptions, 23);
        }
        if (isset($this->disconnectOnSessionTimeout)) {
            $serializer->serializeBoolean(self::$SCHEMA_DISCONNECT_ON_SESSION_TIMEOUT, $this->disconnectOnSessionTimeout, 24);
        }
        if (isset($this->endpointIpAddressType)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_IP_ADDRESS_TYPE, $this->endpointIpAddressType->value, 25);
        }
        if (isset($this->trafficIpAddressType)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_IP_ADDRESS_TYPE, $this->trafficIpAddressType->value, 26);
        }
        if (isset($this->transitGatewayConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_CONFIGURATION, $this->transitGatewayConfiguration, 27);
        }
        if (isset($this->devicePostureOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DEVICE_POSTURE_OPTIONS, $this->devicePostureOptions, 28);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientVpnEndpointId,
            1 => $this->description,
            2 => $this->status,
            3 => $this->creationTime,
            4 => $this->deletionTime,
            5 => $this->dnsName,
            6 => $this->clientCidrBlock,
            7 => $this->dnsServers,
            8 => $this->splitTunnel,
            9 => $this->vpnProtocol,
            10 => $this->transportProtocol,
            11 => $this->vpnPort,
            12 => $this->associatedTargetNetworks,
            13 => $this->serverCertificateArn,
            14 => $this->authenticationOptions,
            15 => $this->connectionLogOptions,
            16 => $this->tags,
            17 => $this->securityGroupIds,
            18 => $this->vpcId,
            19 => $this->selfServicePortalUrl,
            20 => $this->clientConnectOptions,
            21 => $this->sessionTimeoutHours,
            22 => $this->clientLoginBannerOptions,
            23 => $this->clientRouteEnforcementOptions,
            24 => $this->disconnectOnSessionTimeout,
            25 => $this->endpointIpAddressType,
            26 => $this->trafficIpAddressType,
            27 => $this->transitGatewayConfiguration,
            28 => $this->devicePostureOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientVpnEndpointId,
            $this->description,
            $this->status,
            $this->creationTime,
            $this->deletionTime,
            $this->dnsName,
            $this->clientCidrBlock,
            $this->dnsServers,
            $this->splitTunnel,
            $this->vpnProtocol,
            $this->transportProtocol,
            $this->vpnPort,
            $this->associatedTargetNetworks,
            $this->serverCertificateArn,
            $this->authenticationOptions,
            $this->connectionLogOptions,
            $this->tags,
            $this->securityGroupIds,
            $this->vpcId,
            $this->selfServicePortalUrl,
            $this->clientConnectOptions,
            $this->sessionTimeoutHours,
            $this->clientLoginBannerOptions,
            $this->clientRouteEnforcementOptions,
            $this->disconnectOnSessionTimeout,
            $this->endpointIpAddressType,
            $this->trafficIpAddressType,
            $this->transitGatewayConfiguration,
            $this->devicePostureOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
