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
 * Describes a service configuration for a VPC endpoint service.
 */
final class ServiceConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ServiceConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_TYPE;
    private static Schema $SCHEMA_SERVICE_ID;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_SERVICE_STATE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_IDS;
    private static Schema $SCHEMA_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_ACCEPTANCE_REQUIRED;
    private static Schema $SCHEMA_MANAGES_VPC_ENDPOINTS;
    private static Schema $SCHEMA_NETWORK_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_GATEWAY_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_SUPPORTED_IP_ADDRESS_TYPES;
    private static Schema $SCHEMA_BASE_ENDPOINT_DNS_NAMES;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME_CONFIGURATION;
    private static Schema $SCHEMA_PAYER_RESPONSIBILITY;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SUPPORTED_REGIONS;
    private static Schema $SCHEMA_REMOTE_ACCESS_ENABLED;

    public readonly ?ServiceState $serviceState;
    public readonly ?PayerResponsibility $payerResponsibility;

    /**
     * @param list<\Aws\Services\Ec2\Shape\ServiceTypeDetail>|null $serviceType
     * @param ?string $serviceId The ID of the service.
     * @param ?string $serviceName The name of the service.
     * @param ?ServiceState $serviceState The service state.
     * @param list<string>|null $availabilityZoneIds
     * @param list<string>|null $availabilityZones
     * @param ?bool $acceptanceRequired Indicates whether requests from other Amazon Web Services accounts to create an
     *        endpoint to the service must first be accepted.
     * @param ?bool $managesVpcEndpoints Indicates whether the service manages its VPC endpoints. Management of the service
     *        VPC endpoints using the VPC endpoint API is restricted.
     * @param list<string>|null $networkLoadBalancerArns
     * @param list<string>|null $gatewayLoadBalancerArns
     * @param list<\Aws\Services\Ec2\Shape\ServiceConnectivityType>|null $supportedIpAddressTypes
     * @param list<string>|null $baseEndpointDnsNames
     * @param ?string $privateDnsName The private DNS name for the service.
     * @param ?PrivateDnsNameConfiguration $privateDnsNameConfiguration Information about the endpoint service private DNS
     *        name configuration.
     * @param ?PayerResponsibility $payerResponsibility The payer responsibility.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param list<\Aws\Services\Ec2\Shape\SupportedRegionDetail>|null $supportedRegions
     * @param ?bool $remoteAccessEnabled Indicates whether consumers can access the service from a Region other than the
     *        Region where the service is hosted.
     */
    public function __construct(
        public readonly ?array $serviceType = null,
        public readonly ?string $serviceId = null,
        public readonly ?string $serviceName = null,
        ServiceState|string|null $serviceState = null,
        public readonly ?array $availabilityZoneIds = null,
        public readonly ?array $availabilityZones = null,
        public readonly ?bool $acceptanceRequired = null,
        public readonly ?bool $managesVpcEndpoints = null,
        public readonly ?array $networkLoadBalancerArns = null,
        public readonly ?array $gatewayLoadBalancerArns = null,
        public readonly ?array $supportedIpAddressTypes = null,
        public readonly ?array $baseEndpointDnsNames = null,
        public readonly ?string $privateDnsName = null,
        public readonly ?PrivateDnsNameConfiguration $privateDnsNameConfiguration = null,
        PayerResponsibility|string|null $payerResponsibility = null,
        public readonly ?array $tags = null,
        public readonly ?array $supportedRegions = null,
        public readonly ?bool $remoteAccessEnabled = null
    ) {
        $this->serviceState = $serviceState === null || $serviceState instanceof ServiceState ? $serviceState : ServiceState::fromValue($serviceState);
        $this->payerResponsibility = $payerResponsibility === null || $payerResponsibility instanceof PayerResponsibility ? $payerResponsibility : PayerResponsibility::fromValue($payerResponsibility);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::serviceConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_TYPE = $m[0];
        self::$SCHEMA_SERVICE_ID = $m[1];
        self::$SCHEMA_SERVICE_NAME = $m[2];
        self::$SCHEMA_SERVICE_STATE = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE_IDS = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONES = $m[5];
        self::$SCHEMA_ACCEPTANCE_REQUIRED = $m[6];
        self::$SCHEMA_MANAGES_VPC_ENDPOINTS = $m[7];
        self::$SCHEMA_NETWORK_LOAD_BALANCER_ARNS = $m[8];
        self::$SCHEMA_GATEWAY_LOAD_BALANCER_ARNS = $m[9];
        self::$SCHEMA_SUPPORTED_IP_ADDRESS_TYPES = $m[10];
        self::$SCHEMA_BASE_ENDPOINT_DNS_NAMES = $m[11];
        self::$SCHEMA_PRIVATE_DNS_NAME = $m[12];
        self::$SCHEMA_PRIVATE_DNS_NAME_CONFIGURATION = $m[13];
        self::$SCHEMA_PAYER_RESPONSIBILITY = $m[14];
        self::$SCHEMA_TAGS = $m[15];
        self::$SCHEMA_SUPPORTED_REGIONS = $m[16];
        self::$SCHEMA_REMOTE_ACCESS_ENABLED = $m[17];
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
        if (isset($this->serviceType)) {
            $serializer->serializeList(self::$SCHEMA_SERVICE_TYPE, $this->serviceType, 0);
        }
        if (isset($this->serviceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_ID, $this->serviceId, 1);
        }
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 2);
        }
        if (isset($this->serviceState)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_STATE, $this->serviceState->value, 3);
        }
        if (isset($this->availabilityZoneIds)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONE_IDS, $this->availabilityZoneIds, 4);
        }
        if (isset($this->availabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONES, $this->availabilityZones, 5);
        }
        if (isset($this->acceptanceRequired)) {
            $serializer->serializeBoolean(self::$SCHEMA_ACCEPTANCE_REQUIRED, $this->acceptanceRequired, 6);
        }
        if (isset($this->managesVpcEndpoints)) {
            $serializer->serializeBoolean(self::$SCHEMA_MANAGES_VPC_ENDPOINTS, $this->managesVpcEndpoints, 7);
        }
        if (isset($this->networkLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_LOAD_BALANCER_ARNS, $this->networkLoadBalancerArns, 8);
        }
        if (isset($this->gatewayLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_GATEWAY_LOAD_BALANCER_ARNS, $this->gatewayLoadBalancerArns, 9);
        }
        if (isset($this->supportedIpAddressTypes)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_IP_ADDRESS_TYPES, $this->supportedIpAddressTypes, 10);
        }
        if (isset($this->baseEndpointDnsNames)) {
            $serializer->serializeList(self::$SCHEMA_BASE_ENDPOINT_DNS_NAMES, $this->baseEndpointDnsNames, 11);
        }
        if (isset($this->privateDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_NAME, $this->privateDnsName, 12);
        }
        if (isset($this->privateDnsNameConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_PRIVATE_DNS_NAME_CONFIGURATION, $this->privateDnsNameConfiguration, 13);
        }
        if (isset($this->payerResponsibility)) {
            $serializer->serializeString(self::$SCHEMA_PAYER_RESPONSIBILITY, $this->payerResponsibility->value, 14);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 15);
        }
        if (isset($this->supportedRegions)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_REGIONS, $this->supportedRegions, 16);
        }
        if (isset($this->remoteAccessEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_REMOTE_ACCESS_ENABLED, $this->remoteAccessEnabled, 17);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceType,
            1 => $this->serviceId,
            2 => $this->serviceName,
            3 => $this->serviceState,
            4 => $this->availabilityZoneIds,
            5 => $this->availabilityZones,
            6 => $this->acceptanceRequired,
            7 => $this->managesVpcEndpoints,
            8 => $this->networkLoadBalancerArns,
            9 => $this->gatewayLoadBalancerArns,
            10 => $this->supportedIpAddressTypes,
            11 => $this->baseEndpointDnsNames,
            12 => $this->privateDnsName,
            13 => $this->privateDnsNameConfiguration,
            14 => $this->payerResponsibility,
            15 => $this->tags,
            16 => $this->supportedRegions,
            17 => $this->remoteAccessEnabled,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceType,
            $this->serviceId,
            $this->serviceName,
            $this->serviceState,
            $this->availabilityZoneIds,
            $this->availabilityZones,
            $this->acceptanceRequired,
            $this->managesVpcEndpoints,
            $this->networkLoadBalancerArns,
            $this->gatewayLoadBalancerArns,
            $this->supportedIpAddressTypes,
            $this->baseEndpointDnsNames,
            $this->privateDnsName,
            $this->privateDnsNameConfiguration,
            $this->payerResponsibility,
            $this->tags,
            $this->supportedRegions,
            $this->remoteAccessEnabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
