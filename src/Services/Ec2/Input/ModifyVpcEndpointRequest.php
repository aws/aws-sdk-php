<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\DnsOptionsSpecification;
use Aws\Services\Ec2\Shape\IpAddressType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpcEndpointRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcEndpointRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_RESET_POLICY;
    private static Schema $SCHEMA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_ADD_ROUTE_TABLE_IDS;
    private static Schema $SCHEMA_REMOVE_ROUTE_TABLE_IDS;
    private static Schema $SCHEMA_ADD_SUBNET_IDS;
    private static Schema $SCHEMA_REMOVE_SUBNET_IDS;
    private static Schema $SCHEMA_ADD_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_REMOVE_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_DNS_OPTIONS;
    private static Schema $SCHEMA_PRIVATE_DNS_ENABLED;
    private static Schema $SCHEMA_SUBNET_CONFIGURATIONS;

    public readonly ?IpAddressType $ipAddressType;

    /**
     * @param ?string $vpcEndpointId The ID of the endpoint.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $resetPolicy (Gateway endpoint) Specify true to reset the policy document to the default policy. The
     *        default policy allows full access to the service.
     * @param ?string $policyDocument (Interface and gateway endpoints) A policy to attach to the endpoint that controls
     *        access to the service. The policy must be in valid JSON format.
     * @param list<string>|null $addRouteTableIds
     * @param list<string>|null $removeRouteTableIds
     * @param list<string>|null $addSubnetIds
     * @param list<string>|null $removeSubnetIds
     * @param list<string>|null $addSecurityGroupIds
     * @param list<string>|null $removeSecurityGroupIds
     * @param ?IpAddressType $ipAddressType The IP address type for the endpoint.
     * @param ?DnsOptionsSpecification $dnsOptions The DNS options for the endpoint.
     * @param ?bool $privateDnsEnabled (Interface endpoint) Indicates whether a private hosted zone is associated with the
     *        VPC.
     * @param list<\Aws\Services\Ec2\Shape\SubnetConfiguration>|null $subnetConfigurations
     */
    public function __construct(
        public readonly ?string $vpcEndpointId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $resetPolicy = null,
        public readonly ?string $policyDocument = null,
        public readonly ?array $addRouteTableIds = null,
        public readonly ?array $removeRouteTableIds = null,
        public readonly ?array $addSubnetIds = null,
        public readonly ?array $removeSubnetIds = null,
        public readonly ?array $addSecurityGroupIds = null,
        public readonly ?array $removeSecurityGroupIds = null,
        IpAddressType|string|null $ipAddressType = null,
        public readonly ?DnsOptionsSpecification $dnsOptions = null,
        public readonly ?bool $privateDnsEnabled = null,
        public readonly ?array $subnetConfigurations = null
    ) {
        $this->ipAddressType = $ipAddressType === null || $ipAddressType instanceof IpAddressType ? $ipAddressType : IpAddressType::fromValue($ipAddressType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcEndpointRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_RESET_POLICY = $m[2];
        self::$SCHEMA_POLICY_DOCUMENT = $m[3];
        self::$SCHEMA_ADD_ROUTE_TABLE_IDS = $m[4];
        self::$SCHEMA_REMOVE_ROUTE_TABLE_IDS = $m[5];
        self::$SCHEMA_ADD_SUBNET_IDS = $m[6];
        self::$SCHEMA_REMOVE_SUBNET_IDS = $m[7];
        self::$SCHEMA_ADD_SECURITY_GROUP_IDS = $m[8];
        self::$SCHEMA_REMOVE_SECURITY_GROUP_IDS = $m[9];
        self::$SCHEMA_IP_ADDRESS_TYPE = $m[10];
        self::$SCHEMA_DNS_OPTIONS = $m[11];
        self::$SCHEMA_PRIVATE_DNS_ENABLED = $m[12];
        self::$SCHEMA_SUBNET_CONFIGURATIONS = $m[13];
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
        if (isset($this->vpcEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_ID, $this->vpcEndpointId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->resetPolicy)) {
            $serializer->serializeBoolean(self::$SCHEMA_RESET_POLICY, $this->resetPolicy, 2);
        }
        if (isset($this->policyDocument)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_DOCUMENT, $this->policyDocument, 3);
        }
        if (isset($this->addRouteTableIds)) {
            $serializer->serializeList(self::$SCHEMA_ADD_ROUTE_TABLE_IDS, $this->addRouteTableIds, 4);
        }
        if (isset($this->removeRouteTableIds)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_ROUTE_TABLE_IDS, $this->removeRouteTableIds, 5);
        }
        if (isset($this->addSubnetIds)) {
            $serializer->serializeList(self::$SCHEMA_ADD_SUBNET_IDS, $this->addSubnetIds, 6);
        }
        if (isset($this->removeSubnetIds)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_SUBNET_IDS, $this->removeSubnetIds, 7);
        }
        if (isset($this->addSecurityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_ADD_SECURITY_GROUP_IDS, $this->addSecurityGroupIds, 8);
        }
        if (isset($this->removeSecurityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_SECURITY_GROUP_IDS, $this->removeSecurityGroupIds, 9);
        }
        if (isset($this->ipAddressType)) {
            $serializer->serializeString(self::$SCHEMA_IP_ADDRESS_TYPE, $this->ipAddressType->value, 10);
        }
        if (isset($this->dnsOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DNS_OPTIONS, $this->dnsOptions, 11);
        }
        if (isset($this->privateDnsEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRIVATE_DNS_ENABLED, $this->privateDnsEnabled, 12);
        }
        if (isset($this->subnetConfigurations)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_CONFIGURATIONS, $this->subnetConfigurations, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcEndpointId,
            1 => $this->dryRun,
            2 => $this->resetPolicy,
            3 => $this->policyDocument,
            4 => $this->addRouteTableIds,
            5 => $this->removeRouteTableIds,
            6 => $this->addSubnetIds,
            7 => $this->removeSubnetIds,
            8 => $this->addSecurityGroupIds,
            9 => $this->removeSecurityGroupIds,
            10 => $this->ipAddressType,
            11 => $this->dnsOptions,
            12 => $this->privateDnsEnabled,
            13 => $this->subnetConfigurations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcEndpointId,
            $this->dryRun,
            $this->resetPolicy,
            $this->policyDocument,
            $this->addRouteTableIds,
            $this->removeRouteTableIds,
            $this->addSubnetIds,
            $this->removeSubnetIds,
            $this->addSecurityGroupIds,
            $this->removeSecurityGroupIds,
            $this->ipAddressType,
            $this->dnsOptions,
            $this->privateDnsEnabled,
            $this->subnetConfigurations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
