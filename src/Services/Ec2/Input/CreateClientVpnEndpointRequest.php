<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ClientConnectOptions;
use Aws\Services\Ec2\Shape\ClientLoginBannerOptions;
use Aws\Services\Ec2\Shape\ClientRouteEnforcementOptions;
use Aws\Services\Ec2\Shape\ConnectionLogOptions;
use Aws\Services\Ec2\Shape\DevicePostureOptions;
use Aws\Services\Ec2\Shape\EndpointIpAddressType;
use Aws\Services\Ec2\Shape\SelfServicePortal;
use Aws\Services\Ec2\Shape\TrafficIpAddressType;
use Aws\Services\Ec2\Shape\TransitGatewayConfigurationInputStructure;
use Aws\Services\Ec2\Shape\TransportProtocol;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateClientVpnEndpointRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateClientVpnEndpointRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVER_CERTIFICATE_ARN;
    private static Schema $SCHEMA_AUTHENTICATION_OPTIONS;
    private static Schema $SCHEMA_CONNECTION_LOG_OPTIONS;
    private static Schema $SCHEMA_CLIENT_CIDR_BLOCK;
    private static Schema $SCHEMA_DNS_SERVERS;
    private static Schema $SCHEMA_TRANSPORT_PROTOCOL;
    private static Schema $SCHEMA_VPN_PORT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_SPLIT_TUNNEL;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SELF_SERVICE_PORTAL;
    private static Schema $SCHEMA_CLIENT_CONNECT_OPTIONS;
    private static Schema $SCHEMA_SESSION_TIMEOUT_HOURS;
    private static Schema $SCHEMA_CLIENT_LOGIN_BANNER_OPTIONS;
    private static Schema $SCHEMA_CLIENT_ROUTE_ENFORCEMENT_OPTIONS;
    private static Schema $SCHEMA_DISCONNECT_ON_SESSION_TIMEOUT;
    private static Schema $SCHEMA_ENDPOINT_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_TRAFFIC_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_CONFIGURATION;
    private static Schema $SCHEMA_DEVICE_POSTURE_OPTIONS;

    public readonly ?TransportProtocol $transportProtocol;
    public readonly ?SelfServicePortal $selfServicePortal;
    public readonly ?EndpointIpAddressType $endpointIpAddressType;
    public readonly ?TrafficIpAddressType $trafficIpAddressType;

    /**
     * @param ?string $serverCertificateArn The ARN of the server certificate. For more information, see the Certificate
     *        Manager User Guide.
     * @param list<\Aws\Services\Ec2\Shape\ClientVpnAuthenticationRequest>|null $authenticationOptions
     * @param ?ConnectionLogOptions $connectionLogOptions Information about the client connection logging options. If you
     *        enable client connection logging, data about client connections is sent to a Cloudwatch Logs log stream. The
     *        following information is logged: Client connection requests Client connection results (successful and
     * unsuccessful)
     *        Reasons for unsuccessful client connection requests Client connection termination time
     * @param ?string $clientCidrBlock The IPv4 address range, in CIDR notation, from which to assign client IP addresses.
     *        The address range cannot overlap with the local CIDR of the VPC in which the associated subnet is located, or
     * the
     *        routes that you add manually. The address range cannot be changed after the Client VPN endpoint has been
     * created.
     *        Client CIDR range must have a size of at least /22 and must not be greater than /12.
     * @param list<string>|null $dnsServers
     * @param ?TransportProtocol $transportProtocol The transport protocol to be used by the VPN session. Default value: udp
     * @param ?int $vpnPort The port number to assign to the Client VPN endpoint for TCP and UDP traffic. Valid Values: 443
     *        | 1194 Default Value: 443
     * @param ?string $description A brief description of the Client VPN endpoint.
     * @param ?bool $splitTunnel Indicates whether split-tunnel is enabled on the Client VPN endpoint. By default,
     *        split-tunnel on a VPN endpoint is disabled. For information about split-tunnel VPN endpoints, see Split-tunnel
     * Client
     *        VPN endpoint in the Client VPN Administrator Guide.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param list<string>|null $securityGroupIds
     * @param ?string $vpcId The ID of the VPC to associate with the Client VPN endpoint. If no security group IDs are
     *        specified in the request, the default security group for the VPC is applied.
     * @param ?SelfServicePortal $selfServicePortal Specify whether to enable the self-service portal for the Client VPN
     *        endpoint. Default Value: enabled
     * @param ?ClientConnectOptions $clientConnectOptions The options for managing connection authorization for new client
     *        connections.
     * @param ?int $sessionTimeoutHours The maximum VPN session duration time in hours. Valid values: 8 | 10 | 12 | 24
     *        Default value: 24
     * @param ?ClientLoginBannerOptions $clientLoginBannerOptions Options for enabling a customizable text banner that will
     *        be displayed on Amazon Web Services provided clients when a VPN session is established.
     * @param ?ClientRouteEnforcementOptions $clientRouteEnforcementOptions Client route enforcement is a feature of the
     *        Client VPN service that helps enforce administrator defined routes on devices connected through the VPN. T his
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
     *        timeout specified in SessionTimeoutHours is reached. If true, users are prompted to reconnect client VPN. If
     * false,
     *        client VPN attempts to reconnect automatically. The default value is true.
     * @param ?EndpointIpAddressType $endpointIpAddressType The IP address type for the Client VPN endpoint. Valid values
     *        are ipv4 (default) for IPv4 addressing only, ipv6 for IPv6 addressing only, or dual-stack for both IPv4 and
     * IPv6
     *        addressing. When set to dual-stack, clients can connect to the endpoint using either IPv4 or IPv6 addresses..
     * @param ?TrafficIpAddressType $trafficIpAddressType The IP address type for traffic within the Client VPN tunnel.
     *        Valid values are ipv4 (default) for IPv4 traffic only, ipv6 for IPv6 addressing only, or dual-stack for both
     * IPv4 and
     *        IPv6 traffic. When set to dual-stack, clients can access both IPv4 and IPv6 resources through the VPN .
     * @param ?TransitGatewayConfigurationInputStructure $transitGatewayConfiguration The Transit Gateway configuration for
     *        the Client VPN endpoint. Use this parameter to associate the endpoint with a Transit Gateway instead of a VPC.
     * You
     *        cannot specify both TransitGatewayConfiguration and VpcId/SecurityGroupIds.
     * @param ?DevicePostureOptions $devicePostureOptions The device posture options for the Client VPN endpoint. Use this
     *        parameter to specify the device trust providers that the endpoint uses to evaluate the security posture of
     * connecting
     *        devices.
     */
    public function __construct(
        public readonly ?string $serverCertificateArn = null,
        public readonly ?array $authenticationOptions = null,
        public readonly ?ConnectionLogOptions $connectionLogOptions = null,
        public readonly ?string $clientCidrBlock = null,
        public readonly ?array $dnsServers = null,
        TransportProtocol|string|null $transportProtocol = null,
        public readonly ?int $vpnPort = null,
        public readonly ?string $description = null,
        public readonly ?bool $splitTunnel = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?string $vpcId = null,
        SelfServicePortal|string|null $selfServicePortal = null,
        public readonly ?ClientConnectOptions $clientConnectOptions = null,
        public readonly ?int $sessionTimeoutHours = null,
        public readonly ?ClientLoginBannerOptions $clientLoginBannerOptions = null,
        public readonly ?ClientRouteEnforcementOptions $clientRouteEnforcementOptions = null,
        public readonly ?bool $disconnectOnSessionTimeout = null,
        EndpointIpAddressType|string|null $endpointIpAddressType = null,
        TrafficIpAddressType|string|null $trafficIpAddressType = null,
        public readonly ?TransitGatewayConfigurationInputStructure $transitGatewayConfiguration = null,
        public readonly ?DevicePostureOptions $devicePostureOptions = null
    ) {
        $this->transportProtocol = $transportProtocol === null || $transportProtocol instanceof TransportProtocol ? $transportProtocol : TransportProtocol::fromValue($transportProtocol);
        $this->selfServicePortal = $selfServicePortal === null || $selfServicePortal instanceof SelfServicePortal ? $selfServicePortal : SelfServicePortal::fromValue($selfServicePortal);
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
        $s = Schemas::createClientVpnEndpointRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVER_CERTIFICATE_ARN = $m[0];
        self::$SCHEMA_AUTHENTICATION_OPTIONS = $m[1];
        self::$SCHEMA_CONNECTION_LOG_OPTIONS = $m[2];
        self::$SCHEMA_CLIENT_CIDR_BLOCK = $m[3];
        self::$SCHEMA_DNS_SERVERS = $m[4];
        self::$SCHEMA_TRANSPORT_PROTOCOL = $m[5];
        self::$SCHEMA_VPN_PORT = $m[6];
        self::$SCHEMA_DESCRIPTION = $m[7];
        self::$SCHEMA_SPLIT_TUNNEL = $m[8];
        self::$SCHEMA_DRY_RUN = $m[9];
        self::$SCHEMA_CLIENT_TOKEN = $m[10];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[11];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[12];
        self::$SCHEMA_VPC_ID = $m[13];
        self::$SCHEMA_SELF_SERVICE_PORTAL = $m[14];
        self::$SCHEMA_CLIENT_CONNECT_OPTIONS = $m[15];
        self::$SCHEMA_SESSION_TIMEOUT_HOURS = $m[16];
        self::$SCHEMA_CLIENT_LOGIN_BANNER_OPTIONS = $m[17];
        self::$SCHEMA_CLIENT_ROUTE_ENFORCEMENT_OPTIONS = $m[18];
        self::$SCHEMA_DISCONNECT_ON_SESSION_TIMEOUT = $m[19];
        self::$SCHEMA_ENDPOINT_IP_ADDRESS_TYPE = $m[20];
        self::$SCHEMA_TRAFFIC_IP_ADDRESS_TYPE = $m[21];
        self::$SCHEMA_TRANSIT_GATEWAY_CONFIGURATION = $m[22];
        self::$SCHEMA_DEVICE_POSTURE_OPTIONS = $m[23];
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
        if (isset($this->serverCertificateArn)) {
            $serializer->serializeString(self::$SCHEMA_SERVER_CERTIFICATE_ARN, $this->serverCertificateArn, 0);
        }
        if (isset($this->authenticationOptions)) {
            $serializer->serializeList(self::$SCHEMA_AUTHENTICATION_OPTIONS, $this->authenticationOptions, 1);
        }
        if (isset($this->connectionLogOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECTION_LOG_OPTIONS, $this->connectionLogOptions, 2);
        }
        if (isset($this->clientCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_CIDR_BLOCK, $this->clientCidrBlock, 3);
        }
        if (isset($this->dnsServers)) {
            $serializer->serializeList(self::$SCHEMA_DNS_SERVERS, $this->dnsServers, 4);
        }
        if (isset($this->transportProtocol)) {
            $serializer->serializeString(self::$SCHEMA_TRANSPORT_PROTOCOL, $this->transportProtocol->value, 5);
        }
        if (isset($this->vpnPort)) {
            $serializer->serializeInteger(self::$SCHEMA_VPN_PORT, $this->vpnPort, 6);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 7);
        }
        if (isset($this->splitTunnel)) {
            $serializer->serializeBoolean(self::$SCHEMA_SPLIT_TUNNEL, $this->splitTunnel, 8);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 9);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 10);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 11);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 12);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 13);
        }
        if (isset($this->selfServicePortal)) {
            $serializer->serializeString(self::$SCHEMA_SELF_SERVICE_PORTAL, $this->selfServicePortal->value, 14);
        }
        if (isset($this->clientConnectOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_CONNECT_OPTIONS, $this->clientConnectOptions, 15);
        }
        if (isset($this->sessionTimeoutHours)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TIMEOUT_HOURS, $this->sessionTimeoutHours, 16);
        }
        if (isset($this->clientLoginBannerOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_LOGIN_BANNER_OPTIONS, $this->clientLoginBannerOptions, 17);
        }
        if (isset($this->clientRouteEnforcementOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_ROUTE_ENFORCEMENT_OPTIONS, $this->clientRouteEnforcementOptions, 18);
        }
        if (isset($this->disconnectOnSessionTimeout)) {
            $serializer->serializeBoolean(self::$SCHEMA_DISCONNECT_ON_SESSION_TIMEOUT, $this->disconnectOnSessionTimeout, 19);
        }
        if (isset($this->endpointIpAddressType)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_IP_ADDRESS_TYPE, $this->endpointIpAddressType->value, 20);
        }
        if (isset($this->trafficIpAddressType)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_IP_ADDRESS_TYPE, $this->trafficIpAddressType->value, 21);
        }
        if (isset($this->transitGatewayConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_CONFIGURATION, $this->transitGatewayConfiguration, 22);
        }
        if (isset($this->devicePostureOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DEVICE_POSTURE_OPTIONS, $this->devicePostureOptions, 23);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serverCertificateArn,
            1 => $this->authenticationOptions,
            2 => $this->connectionLogOptions,
            3 => $this->clientCidrBlock,
            4 => $this->dnsServers,
            5 => $this->transportProtocol,
            6 => $this->vpnPort,
            7 => $this->description,
            8 => $this->splitTunnel,
            9 => $this->dryRun,
            10 => $this->clientToken,
            11 => $this->tagSpecifications,
            12 => $this->securityGroupIds,
            13 => $this->vpcId,
            14 => $this->selfServicePortal,
            15 => $this->clientConnectOptions,
            16 => $this->sessionTimeoutHours,
            17 => $this->clientLoginBannerOptions,
            18 => $this->clientRouteEnforcementOptions,
            19 => $this->disconnectOnSessionTimeout,
            20 => $this->endpointIpAddressType,
            21 => $this->trafficIpAddressType,
            22 => $this->transitGatewayConfiguration,
            23 => $this->devicePostureOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serverCertificateArn,
            $this->authenticationOptions,
            $this->connectionLogOptions,
            $this->clientCidrBlock,
            $this->dnsServers,
            $this->transportProtocol,
            $this->vpnPort,
            $this->description,
            $this->splitTunnel,
            $this->dryRun,
            $this->clientToken,
            $this->tagSpecifications,
            $this->securityGroupIds,
            $this->vpcId,
            $this->selfServicePortal,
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
