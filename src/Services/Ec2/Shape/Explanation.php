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
 * Describes an explanation code for an unreachable path. For more information, see Reachability Analyzer explanation
 * codes.
 */
final class Explanation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Explanation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACL;
    private static Schema $SCHEMA_ACL_RULE;
    private static Schema $SCHEMA_ADDRESS;
    private static Schema $SCHEMA_ADDRESSES;
    private static Schema $SCHEMA_ATTACHED_TO;
    private static Schema $SCHEMA_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_IDS;
    private static Schema $SCHEMA_CIDRS;
    private static Schema $SCHEMA_COMPONENT;
    private static Schema $SCHEMA_CUSTOMER_GATEWAY;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_DESTINATION_VPC;
    private static Schema $SCHEMA_DIRECTION;
    private static Schema $SCHEMA_EXPLANATION_CODE;
    private static Schema $SCHEMA_INGRESS_ROUTE_TABLE;
    private static Schema $SCHEMA_INTERNET_GATEWAY;
    private static Schema $SCHEMA_LOAD_BALANCER_ARN;
    private static Schema $SCHEMA_CLASSIC_LOAD_BALANCER_LISTENER;
    private static Schema $SCHEMA_LOAD_BALANCER_LISTENER_PORT;
    private static Schema $SCHEMA_LOAD_BALANCER_TARGET;
    private static Schema $SCHEMA_LOAD_BALANCER_TARGET_GROUP;
    private static Schema $SCHEMA_LOAD_BALANCER_TARGET_GROUPS;
    private static Schema $SCHEMA_LOAD_BALANCER_TARGET_PORT;
    private static Schema $SCHEMA_ELASTIC_LOAD_BALANCER_LISTENER;
    private static Schema $SCHEMA_MISSING_COMPONENT;
    private static Schema $SCHEMA_NAT_GATEWAY;
    private static Schema $SCHEMA_NETWORK_INTERFACE;
    private static Schema $SCHEMA_PACKET_FIELD;
    private static Schema $SCHEMA_VPC_PEERING_CONNECTION;
    private static Schema $SCHEMA_PORT;
    private static Schema $SCHEMA_PORT_RANGES;
    private static Schema $SCHEMA_PREFIX_LIST;
    private static Schema $SCHEMA_PROTOCOLS;
    private static Schema $SCHEMA_ROUTE_TABLE_ROUTE;
    private static Schema $SCHEMA_ROUTE_TABLE;
    private static Schema $SCHEMA_SECURITY_GROUP;
    private static Schema $SCHEMA_SECURITY_GROUP_RULE;
    private static Schema $SCHEMA_SECURITY_GROUPS;
    private static Schema $SCHEMA_SOURCE_VPC;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_SUBNET;
    private static Schema $SCHEMA_SUBNET_ROUTE_TABLE;
    private static Schema $SCHEMA_VPC;
    private static Schema $SCHEMA_VPC_ENDPOINT;
    private static Schema $SCHEMA_VPN_CONNECTION;
    private static Schema $SCHEMA_VPN_GATEWAY;
    private static Schema $SCHEMA_TRANSIT_GATEWAY;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ROUTE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ENTRY;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT;
    private static Schema $SCHEMA_COMPONENT_ACCOUNT;
    private static Schema $SCHEMA_COMPONENT_REGION;
    private static Schema $SCHEMA_FIREWALL_STATELESS_RULE;
    private static Schema $SCHEMA_FIREWALL_STATEFUL_RULE;

    /**
     * @param ?AnalysisComponent $acl The network ACL.
     * @param ?AnalysisAclRule $aclRule The network ACL rule.
     * @param ?string $address The IPv4 address, in CIDR notation.
     * @param list<string>|null $addresses
     * @param ?AnalysisComponent $attachedTo The resource to which the component is attached.
     * @param list<string>|null $availabilityZones
     * @param list<string>|null $availabilityZoneIds
     * @param list<string>|null $cidrs
     * @param ?AnalysisComponent $component The component.
     * @param ?AnalysisComponent $customerGateway The customer gateway.
     * @param ?AnalysisComponent $destination The destination.
     * @param ?AnalysisComponent $destinationVpc The destination VPC.
     * @param ?string $direction The direction. The following are the possible values: egress ingress
     * @param ?string $explanationCode The explanation code.
     * @param ?AnalysisComponent $ingressRouteTable The route table.
     * @param ?AnalysisComponent $internetGateway The internet gateway.
     * @param ?string $loadBalancerArn The Amazon Resource Name (ARN) of the load balancer.
     * @param ?AnalysisLoadBalancerListener $classicLoadBalancerListener The listener for a Classic Load Balancer.
     * @param ?int $loadBalancerListenerPort The listener port of the load balancer.
     * @param ?AnalysisLoadBalancerTarget $loadBalancerTarget The target.
     * @param ?AnalysisComponent $loadBalancerTargetGroup The target group.
     * @param list<\Aws\Services\Ec2\Shape\AnalysisComponent>|null $loadBalancerTargetGroups
     * @param ?int $loadBalancerTargetPort The target port.
     * @param ?AnalysisComponent $elasticLoadBalancerListener The load balancer listener.
     * @param ?string $missingComponent The missing component.
     * @param ?AnalysisComponent $natGateway The NAT gateway.
     * @param ?AnalysisComponent $networkInterface The network interface.
     * @param ?string $packetField The packet field.
     * @param ?AnalysisComponent $vpcPeeringConnection The VPC peering connection.
     * @param ?int $port The port.
     * @param list<\Aws\Services\Ec2\Shape\PortRange>|null $portRanges
     * @param ?AnalysisComponent $prefixList The prefix list.
     * @param list<string>|null $protocols
     * @param ?AnalysisRouteTableRoute $routeTableRoute The route table route.
     * @param ?AnalysisComponent $routeTable The route table.
     * @param ?AnalysisComponent $securityGroup The security group.
     * @param ?AnalysisSecurityGroupRule $securityGroupRule The security group rule.
     * @param list<\Aws\Services\Ec2\Shape\AnalysisComponent>|null $securityGroups
     * @param ?AnalysisComponent $sourceVpc The source VPC.
     * @param ?string $state The state.
     * @param ?AnalysisComponent $subnet The subnet.
     * @param ?AnalysisComponent $subnetRouteTable The route table for the subnet.
     * @param ?AnalysisComponent $vpc The component VPC.
     * @param ?AnalysisComponent $vpcEndpoint The VPC endpoint.
     * @param ?AnalysisComponent $vpnConnection The VPN connection.
     * @param ?AnalysisComponent $vpnGateway The VPN gateway.
     * @param ?AnalysisComponent $transitGateway The transit gateway.
     * @param ?AnalysisComponent $transitGatewayRouteTable The transit gateway route table.
     * @param ?TransitGatewayRouteTableRoute $transitGatewayRouteTableRoute The transit gateway route table route.
     * @param ?AnalysisComponent $transitGatewayPolicyTable The transit gateway policy table.
     * @param ?AnalysisTransitGatewayPolicyTableEntry $transitGatewayPolicyTableEntry The transit gateway policy table
     *        entry.
     * @param ?AnalysisComponent $transitGatewayAttachment The transit gateway attachment.
     * @param ?string $componentAccount The Amazon Web Services account for the component.
     * @param ?string $componentRegion The Region for the component.
     * @param ?FirewallStatelessRule $firewallStatelessRule The Network Firewall stateless rule.
     * @param ?FirewallStatefulRule $firewallStatefulRule The Network Firewall stateful rule.
     */
    public function __construct(
        public readonly ?AnalysisComponent $acl = null,
        public readonly ?AnalysisAclRule $aclRule = null,
        public readonly ?string $address = null,
        public readonly ?array $addresses = null,
        public readonly ?AnalysisComponent $attachedTo = null,
        public readonly ?array $availabilityZones = null,
        public readonly ?array $availabilityZoneIds = null,
        public readonly ?array $cidrs = null,
        public readonly ?AnalysisComponent $component = null,
        public readonly ?AnalysisComponent $customerGateway = null,
        public readonly ?AnalysisComponent $destination = null,
        public readonly ?AnalysisComponent $destinationVpc = null,
        public readonly ?string $direction = null,
        public readonly ?string $explanationCode = null,
        public readonly ?AnalysisComponent $ingressRouteTable = null,
        public readonly ?AnalysisComponent $internetGateway = null,
        public readonly ?string $loadBalancerArn = null,
        public readonly ?AnalysisLoadBalancerListener $classicLoadBalancerListener = null,
        public readonly ?int $loadBalancerListenerPort = null,
        public readonly ?AnalysisLoadBalancerTarget $loadBalancerTarget = null,
        public readonly ?AnalysisComponent $loadBalancerTargetGroup = null,
        public readonly ?array $loadBalancerTargetGroups = null,
        public readonly ?int $loadBalancerTargetPort = null,
        public readonly ?AnalysisComponent $elasticLoadBalancerListener = null,
        public readonly ?string $missingComponent = null,
        public readonly ?AnalysisComponent $natGateway = null,
        public readonly ?AnalysisComponent $networkInterface = null,
        public readonly ?string $packetField = null,
        public readonly ?AnalysisComponent $vpcPeeringConnection = null,
        public readonly ?int $port = null,
        public readonly ?array $portRanges = null,
        public readonly ?AnalysisComponent $prefixList = null,
        public readonly ?array $protocols = null,
        public readonly ?AnalysisRouteTableRoute $routeTableRoute = null,
        public readonly ?AnalysisComponent $routeTable = null,
        public readonly ?AnalysisComponent $securityGroup = null,
        public readonly ?AnalysisSecurityGroupRule $securityGroupRule = null,
        public readonly ?array $securityGroups = null,
        public readonly ?AnalysisComponent $sourceVpc = null,
        public readonly ?string $state = null,
        public readonly ?AnalysisComponent $subnet = null,
        public readonly ?AnalysisComponent $subnetRouteTable = null,
        public readonly ?AnalysisComponent $vpc = null,
        public readonly ?AnalysisComponent $vpcEndpoint = null,
        public readonly ?AnalysisComponent $vpnConnection = null,
        public readonly ?AnalysisComponent $vpnGateway = null,
        public readonly ?AnalysisComponent $transitGateway = null,
        public readonly ?AnalysisComponent $transitGatewayRouteTable = null,
        public readonly ?TransitGatewayRouteTableRoute $transitGatewayRouteTableRoute = null,
        public readonly ?AnalysisComponent $transitGatewayPolicyTable = null,
        public readonly ?AnalysisTransitGatewayPolicyTableEntry $transitGatewayPolicyTableEntry = null,
        public readonly ?AnalysisComponent $transitGatewayAttachment = null,
        public readonly ?string $componentAccount = null,
        public readonly ?string $componentRegion = null,
        public readonly ?FirewallStatelessRule $firewallStatelessRule = null,
        public readonly ?FirewallStatefulRule $firewallStatefulRule = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::explanation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACL = $m[0];
        self::$SCHEMA_ACL_RULE = $m[1];
        self::$SCHEMA_ADDRESS = $m[2];
        self::$SCHEMA_ADDRESSES = $m[3];
        self::$SCHEMA_ATTACHED_TO = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONES = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE_IDS = $m[6];
        self::$SCHEMA_CIDRS = $m[7];
        self::$SCHEMA_COMPONENT = $m[8];
        self::$SCHEMA_CUSTOMER_GATEWAY = $m[9];
        self::$SCHEMA_DESTINATION = $m[10];
        self::$SCHEMA_DESTINATION_VPC = $m[11];
        self::$SCHEMA_DIRECTION = $m[12];
        self::$SCHEMA_EXPLANATION_CODE = $m[13];
        self::$SCHEMA_INGRESS_ROUTE_TABLE = $m[14];
        self::$SCHEMA_INTERNET_GATEWAY = $m[15];
        self::$SCHEMA_LOAD_BALANCER_ARN = $m[16];
        self::$SCHEMA_CLASSIC_LOAD_BALANCER_LISTENER = $m[17];
        self::$SCHEMA_LOAD_BALANCER_LISTENER_PORT = $m[18];
        self::$SCHEMA_LOAD_BALANCER_TARGET = $m[19];
        self::$SCHEMA_LOAD_BALANCER_TARGET_GROUP = $m[20];
        self::$SCHEMA_LOAD_BALANCER_TARGET_GROUPS = $m[21];
        self::$SCHEMA_LOAD_BALANCER_TARGET_PORT = $m[22];
        self::$SCHEMA_ELASTIC_LOAD_BALANCER_LISTENER = $m[23];
        self::$SCHEMA_MISSING_COMPONENT = $m[24];
        self::$SCHEMA_NAT_GATEWAY = $m[25];
        self::$SCHEMA_NETWORK_INTERFACE = $m[26];
        self::$SCHEMA_PACKET_FIELD = $m[27];
        self::$SCHEMA_VPC_PEERING_CONNECTION = $m[28];
        self::$SCHEMA_PORT = $m[29];
        self::$SCHEMA_PORT_RANGES = $m[30];
        self::$SCHEMA_PREFIX_LIST = $m[31];
        self::$SCHEMA_PROTOCOLS = $m[32];
        self::$SCHEMA_ROUTE_TABLE_ROUTE = $m[33];
        self::$SCHEMA_ROUTE_TABLE = $m[34];
        self::$SCHEMA_SECURITY_GROUP = $m[35];
        self::$SCHEMA_SECURITY_GROUP_RULE = $m[36];
        self::$SCHEMA_SECURITY_GROUPS = $m[37];
        self::$SCHEMA_SOURCE_VPC = $m[38];
        self::$SCHEMA_STATE = $m[39];
        self::$SCHEMA_SUBNET = $m[40];
        self::$SCHEMA_SUBNET_ROUTE_TABLE = $m[41];
        self::$SCHEMA_VPC = $m[42];
        self::$SCHEMA_VPC_ENDPOINT = $m[43];
        self::$SCHEMA_VPN_CONNECTION = $m[44];
        self::$SCHEMA_VPN_GATEWAY = $m[45];
        self::$SCHEMA_TRANSIT_GATEWAY = $m[46];
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE = $m[47];
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ROUTE = $m[48];
        self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE = $m[49];
        self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ENTRY = $m[50];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT = $m[51];
        self::$SCHEMA_COMPONENT_ACCOUNT = $m[52];
        self::$SCHEMA_COMPONENT_REGION = $m[53];
        self::$SCHEMA_FIREWALL_STATELESS_RULE = $m[54];
        self::$SCHEMA_FIREWALL_STATEFUL_RULE = $m[55];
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
        if (isset($this->acl)) {
            $serializer->serializeStruct(self::$SCHEMA_ACL, $this->acl, 0);
        }
        if (isset($this->aclRule)) {
            $serializer->serializeStruct(self::$SCHEMA_ACL_RULE, $this->aclRule, 1);
        }
        if (isset($this->address)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS, $this->address, 2);
        }
        if (isset($this->addresses)) {
            $serializer->serializeList(self::$SCHEMA_ADDRESSES, $this->addresses, 3);
        }
        if (isset($this->attachedTo)) {
            $serializer->serializeStruct(self::$SCHEMA_ATTACHED_TO, $this->attachedTo, 4);
        }
        if (isset($this->availabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONES, $this->availabilityZones, 5);
        }
        if (isset($this->availabilityZoneIds)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONE_IDS, $this->availabilityZoneIds, 6);
        }
        if (isset($this->cidrs)) {
            $serializer->serializeList(self::$SCHEMA_CIDRS, $this->cidrs, 7);
        }
        if (isset($this->component)) {
            $serializer->serializeStruct(self::$SCHEMA_COMPONENT, $this->component, 8);
        }
        if (isset($this->customerGateway)) {
            $serializer->serializeStruct(self::$SCHEMA_CUSTOMER_GATEWAY, $this->customerGateway, 9);
        }
        if (isset($this->destination)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION, $this->destination, 10);
        }
        if (isset($this->destinationVpc)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_VPC, $this->destinationVpc, 11);
        }
        if (isset($this->direction)) {
            $serializer->serializeString(self::$SCHEMA_DIRECTION, $this->direction, 12);
        }
        if (isset($this->explanationCode)) {
            $serializer->serializeString(self::$SCHEMA_EXPLANATION_CODE, $this->explanationCode, 13);
        }
        if (isset($this->ingressRouteTable)) {
            $serializer->serializeStruct(self::$SCHEMA_INGRESS_ROUTE_TABLE, $this->ingressRouteTable, 14);
        }
        if (isset($this->internetGateway)) {
            $serializer->serializeStruct(self::$SCHEMA_INTERNET_GATEWAY, $this->internetGateway, 15);
        }
        if (isset($this->loadBalancerArn)) {
            $serializer->serializeString(self::$SCHEMA_LOAD_BALANCER_ARN, $this->loadBalancerArn, 16);
        }
        if (isset($this->classicLoadBalancerListener)) {
            $serializer->serializeStruct(self::$SCHEMA_CLASSIC_LOAD_BALANCER_LISTENER, $this->classicLoadBalancerListener, 17);
        }
        if (isset($this->loadBalancerListenerPort)) {
            $serializer->serializeInteger(self::$SCHEMA_LOAD_BALANCER_LISTENER_PORT, $this->loadBalancerListenerPort, 18);
        }
        if (isset($this->loadBalancerTarget)) {
            $serializer->serializeStruct(self::$SCHEMA_LOAD_BALANCER_TARGET, $this->loadBalancerTarget, 19);
        }
        if (isset($this->loadBalancerTargetGroup)) {
            $serializer->serializeStruct(self::$SCHEMA_LOAD_BALANCER_TARGET_GROUP, $this->loadBalancerTargetGroup, 20);
        }
        if (isset($this->loadBalancerTargetGroups)) {
            $serializer->serializeList(self::$SCHEMA_LOAD_BALANCER_TARGET_GROUPS, $this->loadBalancerTargetGroups, 21);
        }
        if (isset($this->loadBalancerTargetPort)) {
            $serializer->serializeInteger(self::$SCHEMA_LOAD_BALANCER_TARGET_PORT, $this->loadBalancerTargetPort, 22);
        }
        if (isset($this->elasticLoadBalancerListener)) {
            $serializer->serializeStruct(self::$SCHEMA_ELASTIC_LOAD_BALANCER_LISTENER, $this->elasticLoadBalancerListener, 23);
        }
        if (isset($this->missingComponent)) {
            $serializer->serializeString(self::$SCHEMA_MISSING_COMPONENT, $this->missingComponent, 24);
        }
        if (isset($this->natGateway)) {
            $serializer->serializeStruct(self::$SCHEMA_NAT_GATEWAY, $this->natGateway, 25);
        }
        if (isset($this->networkInterface)) {
            $serializer->serializeStruct(self::$SCHEMA_NETWORK_INTERFACE, $this->networkInterface, 26);
        }
        if (isset($this->packetField)) {
            $serializer->serializeString(self::$SCHEMA_PACKET_FIELD, $this->packetField, 27);
        }
        if (isset($this->vpcPeeringConnection)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_PEERING_CONNECTION, $this->vpcPeeringConnection, 28);
        }
        if (isset($this->port)) {
            $serializer->serializeInteger(self::$SCHEMA_PORT, $this->port, 29);
        }
        if (isset($this->portRanges)) {
            $serializer->serializeList(self::$SCHEMA_PORT_RANGES, $this->portRanges, 30);
        }
        if (isset($this->prefixList)) {
            $serializer->serializeStruct(self::$SCHEMA_PREFIX_LIST, $this->prefixList, 31);
        }
        if (isset($this->protocols)) {
            $serializer->serializeList(self::$SCHEMA_PROTOCOLS, $this->protocols, 32);
        }
        if (isset($this->routeTableRoute)) {
            $serializer->serializeStruct(self::$SCHEMA_ROUTE_TABLE_ROUTE, $this->routeTableRoute, 33);
        }
        if (isset($this->routeTable)) {
            $serializer->serializeStruct(self::$SCHEMA_ROUTE_TABLE, $this->routeTable, 34);
        }
        if (isset($this->securityGroup)) {
            $serializer->serializeStruct(self::$SCHEMA_SECURITY_GROUP, $this->securityGroup, 35);
        }
        if (isset($this->securityGroupRule)) {
            $serializer->serializeStruct(self::$SCHEMA_SECURITY_GROUP_RULE, $this->securityGroupRule, 36);
        }
        if (isset($this->securityGroups)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUPS, $this->securityGroups, 37);
        }
        if (isset($this->sourceVpc)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_VPC, $this->sourceVpc, 38);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 39);
        }
        if (isset($this->subnet)) {
            $serializer->serializeStruct(self::$SCHEMA_SUBNET, $this->subnet, 40);
        }
        if (isset($this->subnetRouteTable)) {
            $serializer->serializeStruct(self::$SCHEMA_SUBNET_ROUTE_TABLE, $this->subnetRouteTable, 41);
        }
        if (isset($this->vpc)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC, $this->vpc, 42);
        }
        if (isset($this->vpcEndpoint)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_ENDPOINT, $this->vpcEndpoint, 43);
        }
        if (isset($this->vpnConnection)) {
            $serializer->serializeStruct(self::$SCHEMA_VPN_CONNECTION, $this->vpnConnection, 44);
        }
        if (isset($this->vpnGateway)) {
            $serializer->serializeStruct(self::$SCHEMA_VPN_GATEWAY, $this->vpnGateway, 45);
        }
        if (isset($this->transitGateway)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY, $this->transitGateway, 46);
        }
        if (isset($this->transitGatewayRouteTable)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE, $this->transitGatewayRouteTable, 47);
        }
        if (isset($this->transitGatewayRouteTableRoute)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ROUTE, $this->transitGatewayRouteTableRoute, 48);
        }
        if (isset($this->transitGatewayPolicyTable)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE, $this->transitGatewayPolicyTable, 49);
        }
        if (isset($this->transitGatewayPolicyTableEntry)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ENTRY, $this->transitGatewayPolicyTableEntry, 50);
        }
        if (isset($this->transitGatewayAttachment)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT, $this->transitGatewayAttachment, 51);
        }
        if (isset($this->componentAccount)) {
            $serializer->serializeString(self::$SCHEMA_COMPONENT_ACCOUNT, $this->componentAccount, 52);
        }
        if (isset($this->componentRegion)) {
            $serializer->serializeString(self::$SCHEMA_COMPONENT_REGION, $this->componentRegion, 53);
        }
        if (isset($this->firewallStatelessRule)) {
            $serializer->serializeStruct(self::$SCHEMA_FIREWALL_STATELESS_RULE, $this->firewallStatelessRule, 54);
        }
        if (isset($this->firewallStatefulRule)) {
            $serializer->serializeStruct(self::$SCHEMA_FIREWALL_STATEFUL_RULE, $this->firewallStatefulRule, 55);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->acl,
            1 => $this->aclRule,
            2 => $this->address,
            3 => $this->addresses,
            4 => $this->attachedTo,
            5 => $this->availabilityZones,
            6 => $this->availabilityZoneIds,
            7 => $this->cidrs,
            8 => $this->component,
            9 => $this->customerGateway,
            10 => $this->destination,
            11 => $this->destinationVpc,
            12 => $this->direction,
            13 => $this->explanationCode,
            14 => $this->ingressRouteTable,
            15 => $this->internetGateway,
            16 => $this->loadBalancerArn,
            17 => $this->classicLoadBalancerListener,
            18 => $this->loadBalancerListenerPort,
            19 => $this->loadBalancerTarget,
            20 => $this->loadBalancerTargetGroup,
            21 => $this->loadBalancerTargetGroups,
            22 => $this->loadBalancerTargetPort,
            23 => $this->elasticLoadBalancerListener,
            24 => $this->missingComponent,
            25 => $this->natGateway,
            26 => $this->networkInterface,
            27 => $this->packetField,
            28 => $this->vpcPeeringConnection,
            29 => $this->port,
            30 => $this->portRanges,
            31 => $this->prefixList,
            32 => $this->protocols,
            33 => $this->routeTableRoute,
            34 => $this->routeTable,
            35 => $this->securityGroup,
            36 => $this->securityGroupRule,
            37 => $this->securityGroups,
            38 => $this->sourceVpc,
            39 => $this->state,
            40 => $this->subnet,
            41 => $this->subnetRouteTable,
            42 => $this->vpc,
            43 => $this->vpcEndpoint,
            44 => $this->vpnConnection,
            45 => $this->vpnGateway,
            46 => $this->transitGateway,
            47 => $this->transitGatewayRouteTable,
            48 => $this->transitGatewayRouteTableRoute,
            49 => $this->transitGatewayPolicyTable,
            50 => $this->transitGatewayPolicyTableEntry,
            51 => $this->transitGatewayAttachment,
            52 => $this->componentAccount,
            53 => $this->componentRegion,
            54 => $this->firewallStatelessRule,
            55 => $this->firewallStatefulRule,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->acl,
            $this->aclRule,
            $this->address,
            $this->addresses,
            $this->attachedTo,
            $this->availabilityZones,
            $this->availabilityZoneIds,
            $this->cidrs,
            $this->component,
            $this->customerGateway,
            $this->destination,
            $this->destinationVpc,
            $this->direction,
            $this->explanationCode,
            $this->ingressRouteTable,
            $this->internetGateway,
            $this->loadBalancerArn,
            $this->classicLoadBalancerListener,
            $this->loadBalancerListenerPort,
            $this->loadBalancerTarget,
            $this->loadBalancerTargetGroup,
            $this->loadBalancerTargetGroups,
            $this->loadBalancerTargetPort,
            $this->elasticLoadBalancerListener,
            $this->missingComponent,
            $this->natGateway,
            $this->networkInterface,
            $this->packetField,
            $this->vpcPeeringConnection,
            $this->port,
            $this->portRanges,
            $this->prefixList,
            $this->protocols,
            $this->routeTableRoute,
            $this->routeTable,
            $this->securityGroup,
            $this->securityGroupRule,
            $this->securityGroups,
            $this->sourceVpc,
            $this->state,
            $this->subnet,
            $this->subnetRouteTable,
            $this->vpc,
            $this->vpcEndpoint,
            $this->vpnConnection,
            $this->vpnGateway,
            $this->transitGateway,
            $this->transitGatewayRouteTable,
            $this->transitGatewayRouteTableRoute,
            $this->transitGatewayPolicyTable,
            $this->transitGatewayPolicyTableEntry,
            $this->transitGatewayAttachment,
            $this->componentAccount,
            $this->componentRegion,
            $this->firewallStatelessRule,
            $this->firewallStatefulRule
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
