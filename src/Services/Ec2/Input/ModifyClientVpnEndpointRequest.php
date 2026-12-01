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
use Aws\Services\Ec2\Shape\DnsServersOptionsModifyStructure;
use Aws\Services\Ec2\Shape\SelfServicePortal;
use Aws\Services\Ec2\Shape\TransitGatewayConfigurationInputStructure;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyClientVpnEndpointRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyClientVpnEndpointRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_SERVER_CERTIFICATE_ARN;
    private static Schema $SCHEMA_CONNECTION_LOG_OPTIONS;
    private static Schema $SCHEMA_DNS_SERVERS;
    private static Schema $SCHEMA_VPN_PORT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_SPLIT_TUNNEL;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SELF_SERVICE_PORTAL;
    private static Schema $SCHEMA_CLIENT_CONNECT_OPTIONS;
    private static Schema $SCHEMA_SESSION_TIMEOUT_HOURS;
    private static Schema $SCHEMA_CLIENT_LOGIN_BANNER_OPTIONS;
    private static Schema $SCHEMA_CLIENT_ROUTE_ENFORCEMENT_OPTIONS;
    private static Schema $SCHEMA_DISCONNECT_ON_SESSION_TIMEOUT;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_CONFIGURATION;
    private static Schema $SCHEMA_DEVICE_POSTURE_OPTIONS;

    public readonly ?SelfServicePortal $selfServicePortal;

    /**
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint to modify.
     * @param ?string $serverCertificateArn The ARN of the server certificate to be used. The server certificate must be
     *        provisioned in Certificate Manager (ACM).
     * @param ?ConnectionLogOptions $connectionLogOptions Information about the client connection logging options. If you
     *        enable client connection logging, data about client connections is sent to a Cloudwatch Logs log stream. The
     *        following information is logged: Client connection requests Client connection results (successful and
     * unsuccessful)
     *        Reasons for unsuccessful client connection requests Client connection termination time
     * @param ?DnsServersOptionsModifyStructure $dnsServers Information about the DNS servers to be used by Client VPN
     *        connections. A Client VPN endpoint can have up to two DNS servers.
     * @param ?int $vpnPort The port number to assign to the Client VPN endpoint for TCP and UDP traffic. Valid Values: 443
     *        | 1194 Default Value: 443
     * @param ?string $description A brief description of the Client VPN endpoint.
     * @param ?bool $splitTunnel Indicates whether the VPN is split-tunnel. For information about split-tunnel VPN
     *        endpoints, see Split-tunnel Client VPN endpoint in the Client VPN Administrator Guide.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<string>|null $securityGroupIds
     * @param ?string $vpcId The ID of the VPC to associate with the Client VPN endpoint.
     * @param ?SelfServicePortal $selfServicePortal Specify whether to enable the self-service portal for the Client VPN
     *        endpoint.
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
     *        timeout specified in sessionTimeoutHours is reached. If true, users are prompted to reconnect client VPN. If
     * false,
     *        client VPN attempts to reconnect automatically. The default value is true.
     * @param ?TransitGatewayConfigurationInputStructure $transitGatewayConfiguration The Transit Gateway configuration for
     *        the Client VPN endpoint. This option is currently not supported.
     * @param ?DevicePostureOptions $devicePostureOptions The device posture options for the Client VPN endpoint. Specifying
     *        this parameter replaces the entire device posture configuration for the endpoint. To disable device posture
     * and
     *        remove all device trust providers, specify false for Enabled.
     */
    public function __construct(
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?string $serverCertificateArn = null,
        public readonly ?ConnectionLogOptions $connectionLogOptions = null,
        public readonly ?DnsServersOptionsModifyStructure $dnsServers = null,
        public readonly ?int $vpnPort = null,
        public readonly ?string $description = null,
        public readonly ?bool $splitTunnel = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?string $vpcId = null,
        SelfServicePortal|string|null $selfServicePortal = null,
        public readonly ?ClientConnectOptions $clientConnectOptions = null,
        public readonly ?int $sessionTimeoutHours = null,
        public readonly ?ClientLoginBannerOptions $clientLoginBannerOptions = null,
        public readonly ?ClientRouteEnforcementOptions $clientRouteEnforcementOptions = null,
        public readonly ?bool $disconnectOnSessionTimeout = null,
        public readonly ?TransitGatewayConfigurationInputStructure $transitGatewayConfiguration = null,
        public readonly ?DevicePostureOptions $devicePostureOptions = null
    ) {
        $this->selfServicePortal = $selfServicePortal === null || $selfServicePortal instanceof SelfServicePortal ? $selfServicePortal : SelfServicePortal::fromValue($selfServicePortal);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyClientVpnEndpointRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[0];
        self::$SCHEMA_SERVER_CERTIFICATE_ARN = $m[1];
        self::$SCHEMA_CONNECTION_LOG_OPTIONS = $m[2];
        self::$SCHEMA_DNS_SERVERS = $m[3];
        self::$SCHEMA_VPN_PORT = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
        self::$SCHEMA_SPLIT_TUNNEL = $m[6];
        self::$SCHEMA_DRY_RUN = $m[7];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[8];
        self::$SCHEMA_VPC_ID = $m[9];
        self::$SCHEMA_SELF_SERVICE_PORTAL = $m[10];
        self::$SCHEMA_CLIENT_CONNECT_OPTIONS = $m[11];
        self::$SCHEMA_SESSION_TIMEOUT_HOURS = $m[12];
        self::$SCHEMA_CLIENT_LOGIN_BANNER_OPTIONS = $m[13];
        self::$SCHEMA_CLIENT_ROUTE_ENFORCEMENT_OPTIONS = $m[14];
        self::$SCHEMA_DISCONNECT_ON_SESSION_TIMEOUT = $m[15];
        self::$SCHEMA_TRANSIT_GATEWAY_CONFIGURATION = $m[16];
        self::$SCHEMA_DEVICE_POSTURE_OPTIONS = $m[17];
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
        if (isset($this->serverCertificateArn)) {
            $serializer->serializeString(self::$SCHEMA_SERVER_CERTIFICATE_ARN, $this->serverCertificateArn, 1);
        }
        if (isset($this->connectionLogOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECTION_LOG_OPTIONS, $this->connectionLogOptions, 2);
        }
        if (isset($this->dnsServers)) {
            $serializer->serializeStruct(self::$SCHEMA_DNS_SERVERS, $this->dnsServers, 3);
        }
        if (isset($this->vpnPort)) {
            $serializer->serializeInteger(self::$SCHEMA_VPN_PORT, $this->vpnPort, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
        if (isset($this->splitTunnel)) {
            $serializer->serializeBoolean(self::$SCHEMA_SPLIT_TUNNEL, $this->splitTunnel, 6);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 7);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 8);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 9);
        }
        if (isset($this->selfServicePortal)) {
            $serializer->serializeString(self::$SCHEMA_SELF_SERVICE_PORTAL, $this->selfServicePortal->value, 10);
        }
        if (isset($this->clientConnectOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_CONNECT_OPTIONS, $this->clientConnectOptions, 11);
        }
        if (isset($this->sessionTimeoutHours)) {
            $serializer->serializeInteger(self::$SCHEMA_SESSION_TIMEOUT_HOURS, $this->sessionTimeoutHours, 12);
        }
        if (isset($this->clientLoginBannerOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_LOGIN_BANNER_OPTIONS, $this->clientLoginBannerOptions, 13);
        }
        if (isset($this->clientRouteEnforcementOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_ROUTE_ENFORCEMENT_OPTIONS, $this->clientRouteEnforcementOptions, 14);
        }
        if (isset($this->disconnectOnSessionTimeout)) {
            $serializer->serializeBoolean(self::$SCHEMA_DISCONNECT_ON_SESSION_TIMEOUT, $this->disconnectOnSessionTimeout, 15);
        }
        if (isset($this->transitGatewayConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_CONFIGURATION, $this->transitGatewayConfiguration, 16);
        }
        if (isset($this->devicePostureOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DEVICE_POSTURE_OPTIONS, $this->devicePostureOptions, 17);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientVpnEndpointId,
            1 => $this->serverCertificateArn,
            2 => $this->connectionLogOptions,
            3 => $this->dnsServers,
            4 => $this->vpnPort,
            5 => $this->description,
            6 => $this->splitTunnel,
            7 => $this->dryRun,
            8 => $this->securityGroupIds,
            9 => $this->vpcId,
            10 => $this->selfServicePortal,
            11 => $this->clientConnectOptions,
            12 => $this->sessionTimeoutHours,
            13 => $this->clientLoginBannerOptions,
            14 => $this->clientRouteEnforcementOptions,
            15 => $this->disconnectOnSessionTimeout,
            16 => $this->transitGatewayConfiguration,
            17 => $this->devicePostureOptions,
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
            $this->serverCertificateArn,
            $this->connectionLogOptions,
            $this->dnsServers,
            $this->vpnPort,
            $this->description,
            $this->splitTunnel,
            $this->dryRun,
            $this->securityGroupIds,
            $this->vpcId,
            $this->selfServicePortal,
            $this->clientConnectOptions,
            $this->sessionTimeoutHours,
            $this->clientLoginBannerOptions,
            $this->clientRouteEnforcementOptions,
            $this->disconnectOnSessionTimeout,
            $this->transitGatewayConfiguration,
            $this->devicePostureOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
