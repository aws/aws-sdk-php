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
 * Describes a VPC endpoint.
 */
final class VpcEndpoint implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcEndpoint';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_VPC_ENDPOINT_TYPE;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_ROUTE_TABLE_IDS;
    private static Schema $SCHEMA_SUBNET_IDS;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_DNS_OPTIONS;
    private static Schema $SCHEMA_PRIVATE_DNS_ENABLED;
    private static Schema $SCHEMA_REQUESTER_MANAGED;
    private static Schema $SCHEMA_NETWORK_INTERFACE_IDS;
    private static Schema $SCHEMA_DNS_ENTRIES;
    private static Schema $SCHEMA_CREATION_TIMESTAMP;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_LAST_ERROR;
    private static Schema $SCHEMA_IPV4_PREFIXES;
    private static Schema $SCHEMA_IPV6_PREFIXES;
    private static Schema $SCHEMA_FAILURE_REASON;
    private static Schema $SCHEMA_SERVICE_NETWORK_ARN;
    private static Schema $SCHEMA_RESOURCE_CONFIGURATION_ARN;
    private static Schema $SCHEMA_SERVICE_REGION;
    private static Schema $SCHEMA_PAYER_RESPONSIBILITIES;

    public readonly ?VpcEndpointType $vpcEndpointType;
    public readonly ?State $state;
    public readonly ?IpAddressType $ipAddressType;

    /**
     * @param ?string $vpcEndpointId The ID of the endpoint.
     * @param ?VpcEndpointType $vpcEndpointType The type of endpoint. For more information about the types of VPC endpoints,
     *        see VPC endpoints in the Amazon Web Services PrivateLink User Guide.
     * @param ?string $vpcId The ID of the VPC to which the endpoint is associated.
     * @param ?string $serviceName The name of the service to which the endpoint is associated.
     * @param ?State $state The state of the endpoint.
     * @param ?string $policyDocument The policy document associated with the endpoint, if applicable.
     * @param list<string>|null $routeTableIds
     * @param list<string>|null $subnetIds
     * @param list<\Aws\Services\Ec2\Shape\SecurityGroupIdentifier>|null $groups
     * @param ?IpAddressType $ipAddressType The IP address type for the endpoint.
     * @param ?DnsOptions $dnsOptions The DNS options for the endpoint.
     * @param ?bool $privateDnsEnabled (Interface endpoint) Indicates whether the VPC is associated with a private hosted
     *        zone.
     * @param ?bool $requesterManaged Indicates whether the endpoint is being managed by its service.
     * @param list<string>|null $networkInterfaceIds
     * @param list<\Aws\Services\Ec2\Shape\DnsEntry>|null $dnsEntries
     * @param ?float $creationTimestamp The date and time that the endpoint was created.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the endpoint.
     * @param ?LastError $lastError The last error that occurred for endpoint.
     * @param list<\Aws\Services\Ec2\Shape\SubnetIpPrefixes>|null $ipv4Prefixes
     * @param list<\Aws\Services\Ec2\Shape\SubnetIpPrefixes>|null $ipv6Prefixes
     * @param ?string $failureReason Reason for the failure.
     * @param ?string $serviceNetworkArn The Amazon Resource Name (ARN) of the service network.
     * @param ?string $resourceConfigurationArn The Amazon Resource Name (ARN) of the resource configuration.
     * @param ?string $serviceRegion The Region where the service is hosted.
     * @param list<\Aws\Services\Ec2\Shape\PayerResponsibilityEntry>|null $payerResponsibilities
     */
    public function __construct(
        public readonly ?string $vpcEndpointId = null,
        VpcEndpointType|string|null $vpcEndpointType = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $serviceName = null,
        State|string|null $state = null,
        public readonly ?string $policyDocument = null,
        public readonly ?array $routeTableIds = null,
        public readonly ?array $subnetIds = null,
        public readonly ?array $groups = null,
        IpAddressType|string|null $ipAddressType = null,
        public readonly ?DnsOptions $dnsOptions = null,
        public readonly ?bool $privateDnsEnabled = null,
        public readonly ?bool $requesterManaged = null,
        public readonly ?array $networkInterfaceIds = null,
        public readonly ?array $dnsEntries = null,
        public readonly ?float $creationTimestamp = null,
        public readonly ?array $tags = null,
        public readonly ?string $ownerId = null,
        public readonly ?LastError $lastError = null,
        public readonly ?array $ipv4Prefixes = null,
        public readonly ?array $ipv6Prefixes = null,
        public readonly ?string $failureReason = null,
        public readonly ?string $serviceNetworkArn = null,
        public readonly ?string $resourceConfigurationArn = null,
        public readonly ?string $serviceRegion = null,
        public readonly ?array $payerResponsibilities = null
    ) {
        $this->vpcEndpointType = $vpcEndpointType === null || $vpcEndpointType instanceof VpcEndpointType ? $vpcEndpointType : VpcEndpointType::fromValue($vpcEndpointType);
        $this->state = $state === null || $state instanceof State ? $state : State::fromValue($state);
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
        $s = Schemas::vpcEndpoint();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[0];
        self::$SCHEMA_VPC_ENDPOINT_TYPE = $m[1];
        self::$SCHEMA_VPC_ID = $m[2];
        self::$SCHEMA_SERVICE_NAME = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_POLICY_DOCUMENT = $m[5];
        self::$SCHEMA_ROUTE_TABLE_IDS = $m[6];
        self::$SCHEMA_SUBNET_IDS = $m[7];
        self::$SCHEMA_GROUPS = $m[8];
        self::$SCHEMA_IP_ADDRESS_TYPE = $m[9];
        self::$SCHEMA_DNS_OPTIONS = $m[10];
        self::$SCHEMA_PRIVATE_DNS_ENABLED = $m[11];
        self::$SCHEMA_REQUESTER_MANAGED = $m[12];
        self::$SCHEMA_NETWORK_INTERFACE_IDS = $m[13];
        self::$SCHEMA_DNS_ENTRIES = $m[14];
        self::$SCHEMA_CREATION_TIMESTAMP = $m[15];
        self::$SCHEMA_TAGS = $m[16];
        self::$SCHEMA_OWNER_ID = $m[17];
        self::$SCHEMA_LAST_ERROR = $m[18];
        self::$SCHEMA_IPV4_PREFIXES = $m[19];
        self::$SCHEMA_IPV6_PREFIXES = $m[20];
        self::$SCHEMA_FAILURE_REASON = $m[21];
        self::$SCHEMA_SERVICE_NETWORK_ARN = $m[22];
        self::$SCHEMA_RESOURCE_CONFIGURATION_ARN = $m[23];
        self::$SCHEMA_SERVICE_REGION = $m[24];
        self::$SCHEMA_PAYER_RESPONSIBILITIES = $m[25];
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
        if (isset($this->vpcEndpointType)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_TYPE, $this->vpcEndpointType->value, 1);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 2);
        }
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->policyDocument)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_DOCUMENT, $this->policyDocument, 5);
        }
        if (isset($this->routeTableIds)) {
            $serializer->serializeList(self::$SCHEMA_ROUTE_TABLE_IDS, $this->routeTableIds, 6);
        }
        if (isset($this->subnetIds)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_IDS, $this->subnetIds, 7);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 8);
        }
        if (isset($this->ipAddressType)) {
            $serializer->serializeString(self::$SCHEMA_IP_ADDRESS_TYPE, $this->ipAddressType->value, 9);
        }
        if (isset($this->dnsOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DNS_OPTIONS, $this->dnsOptions, 10);
        }
        if (isset($this->privateDnsEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRIVATE_DNS_ENABLED, $this->privateDnsEnabled, 11);
        }
        if (isset($this->requesterManaged)) {
            $serializer->serializeBoolean(self::$SCHEMA_REQUESTER_MANAGED, $this->requesterManaged, 12);
        }
        if (isset($this->networkInterfaceIds)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_INTERFACE_IDS, $this->networkInterfaceIds, 13);
        }
        if (isset($this->dnsEntries)) {
            $serializer->serializeList(self::$SCHEMA_DNS_ENTRIES, $this->dnsEntries, 14);
        }
        if (isset($this->creationTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIMESTAMP, $this->creationTimestamp, 15);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 16);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 17);
        }
        if (isset($this->lastError)) {
            $serializer->serializeStruct(self::$SCHEMA_LAST_ERROR, $this->lastError, 18);
        }
        if (isset($this->ipv4Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_PREFIXES, $this->ipv4Prefixes, 19);
        }
        if (isset($this->ipv6Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_PREFIXES, $this->ipv6Prefixes, 20);
        }
        if (isset($this->failureReason)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_REASON, $this->failureReason, 21);
        }
        if (isset($this->serviceNetworkArn)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NETWORK_ARN, $this->serviceNetworkArn, 22);
        }
        if (isset($this->resourceConfigurationArn)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_CONFIGURATION_ARN, $this->resourceConfigurationArn, 23);
        }
        if (isset($this->serviceRegion)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_REGION, $this->serviceRegion, 24);
        }
        if (isset($this->payerResponsibilities)) {
            $serializer->serializeList(self::$SCHEMA_PAYER_RESPONSIBILITIES, $this->payerResponsibilities, 25);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcEndpointId,
            1 => $this->vpcEndpointType,
            2 => $this->vpcId,
            3 => $this->serviceName,
            4 => $this->state,
            5 => $this->policyDocument,
            6 => $this->routeTableIds,
            7 => $this->subnetIds,
            8 => $this->groups,
            9 => $this->ipAddressType,
            10 => $this->dnsOptions,
            11 => $this->privateDnsEnabled,
            12 => $this->requesterManaged,
            13 => $this->networkInterfaceIds,
            14 => $this->dnsEntries,
            15 => $this->creationTimestamp,
            16 => $this->tags,
            17 => $this->ownerId,
            18 => $this->lastError,
            19 => $this->ipv4Prefixes,
            20 => $this->ipv6Prefixes,
            21 => $this->failureReason,
            22 => $this->serviceNetworkArn,
            23 => $this->resourceConfigurationArn,
            24 => $this->serviceRegion,
            25 => $this->payerResponsibilities,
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
            $this->vpcEndpointType,
            $this->vpcId,
            $this->serviceName,
            $this->state,
            $this->policyDocument,
            $this->routeTableIds,
            $this->subnetIds,
            $this->groups,
            $this->ipAddressType,
            $this->dnsOptions,
            $this->privateDnsEnabled,
            $this->requesterManaged,
            $this->networkInterfaceIds,
            $this->dnsEntries,
            $this->creationTimestamp,
            $this->tags,
            $this->ownerId,
            $this->lastError,
            $this->ipv4Prefixes,
            $this->ipv6Prefixes,
            $this->failureReason,
            $this->serviceNetworkArn,
            $this->resourceConfigurationArn,
            $this->serviceRegion,
            $this->payerResponsibilities
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
