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
 * Describes a path component.
 */
final class PathComponent implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PathComponent';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SEQUENCE_NUMBER;
    private static Schema $SCHEMA_ACL_RULE;
    private static Schema $SCHEMA_ATTACHED_TO;
    private static Schema $SCHEMA_COMPONENT;
    private static Schema $SCHEMA_DESTINATION_VPC;
    private static Schema $SCHEMA_OUTBOUND_HEADER;
    private static Schema $SCHEMA_INBOUND_HEADER;
    private static Schema $SCHEMA_ROUTE_TABLE_ROUTE;
    private static Schema $SCHEMA_SECURITY_GROUP_RULE;
    private static Schema $SCHEMA_SOURCE_VPC;
    private static Schema $SCHEMA_SUBNET;
    private static Schema $SCHEMA_VPC;
    private static Schema $SCHEMA_ADDITIONAL_DETAILS;
    private static Schema $SCHEMA_TRANSIT_GATEWAY;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ROUTE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ENTRY;
    private static Schema $SCHEMA_EXPLANATIONS;
    private static Schema $SCHEMA_ELASTIC_LOAD_BALANCER_LISTENER;
    private static Schema $SCHEMA_FIREWALL_STATELESS_RULE;
    private static Schema $SCHEMA_FIREWALL_STATEFUL_RULE;
    private static Schema $SCHEMA_SERVICE_NAME;

    /**
     * @param ?int $sequenceNumber The sequence number.
     * @param ?AnalysisAclRule $aclRule The network ACL rule.
     * @param ?AnalysisComponent $attachedTo The resource to which the path component is attached.
     * @param ?AnalysisComponent $component The component.
     * @param ?AnalysisComponent $destinationVpc The destination VPC.
     * @param ?AnalysisPacketHeader $outboundHeader The outbound header.
     * @param ?AnalysisPacketHeader $inboundHeader The inbound header.
     * @param ?AnalysisRouteTableRoute $routeTableRoute The route table route.
     * @param ?AnalysisSecurityGroupRule $securityGroupRule The security group rule.
     * @param ?AnalysisComponent $sourceVpc The source VPC.
     * @param ?AnalysisComponent $subnet The subnet.
     * @param ?AnalysisComponent $vpc The component VPC.
     * @param list<\Aws\Services\Ec2\Shape\AdditionalDetail>|null $additionalDetails
     * @param ?AnalysisComponent $transitGateway The transit gateway.
     * @param ?TransitGatewayRouteTableRoute $transitGatewayRouteTableRoute The route in a transit gateway route table.
     * @param ?AnalysisTransitGatewayPolicyTableEntry $transitGatewayPolicyTableEntry The entry in a transit gateway policy
     *        table.
     * @param list<\Aws\Services\Ec2\Shape\Explanation>|null $explanations
     * @param ?AnalysisComponent $elasticLoadBalancerListener The load balancer listener.
     * @param ?FirewallStatelessRule $firewallStatelessRule The Network Firewall stateless rule.
     * @param ?FirewallStatefulRule $firewallStatefulRule The Network Firewall stateful rule.
     * @param ?string $serviceName The name of the VPC endpoint service.
     */
    public function __construct(
        public readonly ?int $sequenceNumber = null,
        public readonly ?AnalysisAclRule $aclRule = null,
        public readonly ?AnalysisComponent $attachedTo = null,
        public readonly ?AnalysisComponent $component = null,
        public readonly ?AnalysisComponent $destinationVpc = null,
        public readonly ?AnalysisPacketHeader $outboundHeader = null,
        public readonly ?AnalysisPacketHeader $inboundHeader = null,
        public readonly ?AnalysisRouteTableRoute $routeTableRoute = null,
        public readonly ?AnalysisSecurityGroupRule $securityGroupRule = null,
        public readonly ?AnalysisComponent $sourceVpc = null,
        public readonly ?AnalysisComponent $subnet = null,
        public readonly ?AnalysisComponent $vpc = null,
        public readonly ?array $additionalDetails = null,
        public readonly ?AnalysisComponent $transitGateway = null,
        public readonly ?TransitGatewayRouteTableRoute $transitGatewayRouteTableRoute = null,
        public readonly ?AnalysisTransitGatewayPolicyTableEntry $transitGatewayPolicyTableEntry = null,
        public readonly ?array $explanations = null,
        public readonly ?AnalysisComponent $elasticLoadBalancerListener = null,
        public readonly ?FirewallStatelessRule $firewallStatelessRule = null,
        public readonly ?FirewallStatefulRule $firewallStatefulRule = null,
        public readonly ?string $serviceName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::pathComponent();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SEQUENCE_NUMBER = $m[0];
        self::$SCHEMA_ACL_RULE = $m[1];
        self::$SCHEMA_ATTACHED_TO = $m[2];
        self::$SCHEMA_COMPONENT = $m[3];
        self::$SCHEMA_DESTINATION_VPC = $m[4];
        self::$SCHEMA_OUTBOUND_HEADER = $m[5];
        self::$SCHEMA_INBOUND_HEADER = $m[6];
        self::$SCHEMA_ROUTE_TABLE_ROUTE = $m[7];
        self::$SCHEMA_SECURITY_GROUP_RULE = $m[8];
        self::$SCHEMA_SOURCE_VPC = $m[9];
        self::$SCHEMA_SUBNET = $m[10];
        self::$SCHEMA_VPC = $m[11];
        self::$SCHEMA_ADDITIONAL_DETAILS = $m[12];
        self::$SCHEMA_TRANSIT_GATEWAY = $m[13];
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ROUTE = $m[14];
        self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ENTRY = $m[15];
        self::$SCHEMA_EXPLANATIONS = $m[16];
        self::$SCHEMA_ELASTIC_LOAD_BALANCER_LISTENER = $m[17];
        self::$SCHEMA_FIREWALL_STATELESS_RULE = $m[18];
        self::$SCHEMA_FIREWALL_STATEFUL_RULE = $m[19];
        self::$SCHEMA_SERVICE_NAME = $m[20];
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
        if (isset($this->sequenceNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_SEQUENCE_NUMBER, $this->sequenceNumber, 0);
        }
        if (isset($this->aclRule)) {
            $serializer->serializeStruct(self::$SCHEMA_ACL_RULE, $this->aclRule, 1);
        }
        if (isset($this->attachedTo)) {
            $serializer->serializeStruct(self::$SCHEMA_ATTACHED_TO, $this->attachedTo, 2);
        }
        if (isset($this->component)) {
            $serializer->serializeStruct(self::$SCHEMA_COMPONENT, $this->component, 3);
        }
        if (isset($this->destinationVpc)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_VPC, $this->destinationVpc, 4);
        }
        if (isset($this->outboundHeader)) {
            $serializer->serializeStruct(self::$SCHEMA_OUTBOUND_HEADER, $this->outboundHeader, 5);
        }
        if (isset($this->inboundHeader)) {
            $serializer->serializeStruct(self::$SCHEMA_INBOUND_HEADER, $this->inboundHeader, 6);
        }
        if (isset($this->routeTableRoute)) {
            $serializer->serializeStruct(self::$SCHEMA_ROUTE_TABLE_ROUTE, $this->routeTableRoute, 7);
        }
        if (isset($this->securityGroupRule)) {
            $serializer->serializeStruct(self::$SCHEMA_SECURITY_GROUP_RULE, $this->securityGroupRule, 8);
        }
        if (isset($this->sourceVpc)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_VPC, $this->sourceVpc, 9);
        }
        if (isset($this->subnet)) {
            $serializer->serializeStruct(self::$SCHEMA_SUBNET, $this->subnet, 10);
        }
        if (isset($this->vpc)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC, $this->vpc, 11);
        }
        if (isset($this->additionalDetails)) {
            $serializer->serializeList(self::$SCHEMA_ADDITIONAL_DETAILS, $this->additionalDetails, 12);
        }
        if (isset($this->transitGateway)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY, $this->transitGateway, 13);
        }
        if (isset($this->transitGatewayRouteTableRoute)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ROUTE, $this->transitGatewayRouteTableRoute, 14);
        }
        if (isset($this->transitGatewayPolicyTableEntry)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ENTRY, $this->transitGatewayPolicyTableEntry, 15);
        }
        if (isset($this->explanations)) {
            $serializer->serializeList(self::$SCHEMA_EXPLANATIONS, $this->explanations, 16);
        }
        if (isset($this->elasticLoadBalancerListener)) {
            $serializer->serializeStruct(self::$SCHEMA_ELASTIC_LOAD_BALANCER_LISTENER, $this->elasticLoadBalancerListener, 17);
        }
        if (isset($this->firewallStatelessRule)) {
            $serializer->serializeStruct(self::$SCHEMA_FIREWALL_STATELESS_RULE, $this->firewallStatelessRule, 18);
        }
        if (isset($this->firewallStatefulRule)) {
            $serializer->serializeStruct(self::$SCHEMA_FIREWALL_STATEFUL_RULE, $this->firewallStatefulRule, 19);
        }
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 20);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sequenceNumber,
            1 => $this->aclRule,
            2 => $this->attachedTo,
            3 => $this->component,
            4 => $this->destinationVpc,
            5 => $this->outboundHeader,
            6 => $this->inboundHeader,
            7 => $this->routeTableRoute,
            8 => $this->securityGroupRule,
            9 => $this->sourceVpc,
            10 => $this->subnet,
            11 => $this->vpc,
            12 => $this->additionalDetails,
            13 => $this->transitGateway,
            14 => $this->transitGatewayRouteTableRoute,
            15 => $this->transitGatewayPolicyTableEntry,
            16 => $this->explanations,
            17 => $this->elasticLoadBalancerListener,
            18 => $this->firewallStatelessRule,
            19 => $this->firewallStatefulRule,
            20 => $this->serviceName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sequenceNumber,
            $this->aclRule,
            $this->attachedTo,
            $this->component,
            $this->destinationVpc,
            $this->outboundHeader,
            $this->inboundHeader,
            $this->routeTableRoute,
            $this->securityGroupRule,
            $this->sourceVpc,
            $this->subnet,
            $this->vpc,
            $this->additionalDetails,
            $this->transitGateway,
            $this->transitGatewayRouteTableRoute,
            $this->transitGatewayPolicyTableEntry,
            $this->explanations,
            $this->elasticLoadBalancerListener,
            $this->firewallStatelessRule,
            $this->firewallStatefulRule,
            $this->serviceName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
