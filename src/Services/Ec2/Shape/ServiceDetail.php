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
 * Describes a VPC endpoint service.
 */
final class ServiceDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ServiceDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_SERVICE_ID;
    private static Schema $SCHEMA_SERVICE_TYPE;
    private static Schema $SCHEMA_SERVICE_REGION;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_IDS;
    private static Schema $SCHEMA_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_OWNER;
    private static Schema $SCHEMA_BASE_ENDPOINT_DNS_NAMES;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME;
    private static Schema $SCHEMA_PRIVATE_DNS_NAMES;
    private static Schema $SCHEMA_VPC_ENDPOINT_POLICY_SUPPORTED;
    private static Schema $SCHEMA_ACCEPTANCE_REQUIRED;
    private static Schema $SCHEMA_MANAGES_VPC_ENDPOINTS;
    private static Schema $SCHEMA_PAYER_RESPONSIBILITY;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME_VERIFICATION_STATE;
    private static Schema $SCHEMA_SUPPORTED_IP_ADDRESS_TYPES;

    public readonly ?PayerResponsibility $payerResponsibility;
    public readonly ?DnsNameState $privateDnsNameVerificationState;

    /**
     * @param ?string $serviceName The name of the service.
     * @param ?string $serviceId The ID of the endpoint service.
     * @param list<\Aws\Services\Ec2\Shape\ServiceTypeDetail>|null $serviceType
     * @param ?string $serviceRegion The Region where the service is hosted.
     * @param list<string>|null $availabilityZoneIds
     * @param list<string>|null $availabilityZones
     * @param ?string $owner The Amazon Web Services account ID of the service owner.
     * @param list<string>|null $baseEndpointDnsNames
     * @param ?string $privateDnsName The private DNS name for the service.
     * @param list<\Aws\Services\Ec2\Shape\PrivateDnsDetails>|null $privateDnsNames
     * @param ?bool $vpcEndpointPolicySupported Indicates whether the service supports endpoint policies.
     * @param ?bool $acceptanceRequired Indicates whether VPC endpoint connection requests to the service must be accepted
     *        by the service owner.
     * @param ?bool $managesVpcEndpoints Indicates whether the service manages its VPC endpoints. Management of the service
     *        VPC endpoints using the VPC endpoint API is restricted.
     * @param ?PayerResponsibility $payerResponsibility The payer responsibility.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?DnsNameState $privateDnsNameVerificationState The verification state of the VPC endpoint service. Consumers
     *        of the endpoint service cannot use the private name when the state is not verified.
     * @param list<\Aws\Services\Ec2\Shape\ServiceConnectivityType>|null $supportedIpAddressTypes
     */
    public function __construct(
        public readonly ?string $serviceName = null,
        public readonly ?string $serviceId = null,
        public readonly ?array $serviceType = null,
        public readonly ?string $serviceRegion = null,
        public readonly ?array $availabilityZoneIds = null,
        public readonly ?array $availabilityZones = null,
        public readonly ?string $owner = null,
        public readonly ?array $baseEndpointDnsNames = null,
        public readonly ?string $privateDnsName = null,
        public readonly ?array $privateDnsNames = null,
        public readonly ?bool $vpcEndpointPolicySupported = null,
        public readonly ?bool $acceptanceRequired = null,
        public readonly ?bool $managesVpcEndpoints = null,
        PayerResponsibility|string|null $payerResponsibility = null,
        public readonly ?array $tags = null,
        DnsNameState|string|null $privateDnsNameVerificationState = null,
        public readonly ?array $supportedIpAddressTypes = null
    ) {
        $this->payerResponsibility = $payerResponsibility === null || $payerResponsibility instanceof PayerResponsibility ? $payerResponsibility : PayerResponsibility::fromValue($payerResponsibility);
        $this->privateDnsNameVerificationState = $privateDnsNameVerificationState === null || $privateDnsNameVerificationState instanceof DnsNameState ? $privateDnsNameVerificationState : DnsNameState::fromValue($privateDnsNameVerificationState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::serviceDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_NAME = $m[0];
        self::$SCHEMA_SERVICE_ID = $m[1];
        self::$SCHEMA_SERVICE_TYPE = $m[2];
        self::$SCHEMA_SERVICE_REGION = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE_IDS = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONES = $m[5];
        self::$SCHEMA_OWNER = $m[6];
        self::$SCHEMA_BASE_ENDPOINT_DNS_NAMES = $m[7];
        self::$SCHEMA_PRIVATE_DNS_NAME = $m[8];
        self::$SCHEMA_PRIVATE_DNS_NAMES = $m[9];
        self::$SCHEMA_VPC_ENDPOINT_POLICY_SUPPORTED = $m[10];
        self::$SCHEMA_ACCEPTANCE_REQUIRED = $m[11];
        self::$SCHEMA_MANAGES_VPC_ENDPOINTS = $m[12];
        self::$SCHEMA_PAYER_RESPONSIBILITY = $m[13];
        self::$SCHEMA_TAGS = $m[14];
        self::$SCHEMA_PRIVATE_DNS_NAME_VERIFICATION_STATE = $m[15];
        self::$SCHEMA_SUPPORTED_IP_ADDRESS_TYPES = $m[16];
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
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 0);
        }
        if (isset($this->serviceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_ID, $this->serviceId, 1);
        }
        if (isset($this->serviceType)) {
            $serializer->serializeList(self::$SCHEMA_SERVICE_TYPE, $this->serviceType, 2);
        }
        if (isset($this->serviceRegion)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_REGION, $this->serviceRegion, 3);
        }
        if (isset($this->availabilityZoneIds)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONE_IDS, $this->availabilityZoneIds, 4);
        }
        if (isset($this->availabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONES, $this->availabilityZones, 5);
        }
        if (isset($this->owner)) {
            $serializer->serializeString(self::$SCHEMA_OWNER, $this->owner, 6);
        }
        if (isset($this->baseEndpointDnsNames)) {
            $serializer->serializeList(self::$SCHEMA_BASE_ENDPOINT_DNS_NAMES, $this->baseEndpointDnsNames, 7);
        }
        if (isset($this->privateDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_NAME, $this->privateDnsName, 8);
        }
        if (isset($this->privateDnsNames)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_DNS_NAMES, $this->privateDnsNames, 9);
        }
        if (isset($this->vpcEndpointPolicySupported)) {
            $serializer->serializeBoolean(self::$SCHEMA_VPC_ENDPOINT_POLICY_SUPPORTED, $this->vpcEndpointPolicySupported, 10);
        }
        if (isset($this->acceptanceRequired)) {
            $serializer->serializeBoolean(self::$SCHEMA_ACCEPTANCE_REQUIRED, $this->acceptanceRequired, 11);
        }
        if (isset($this->managesVpcEndpoints)) {
            $serializer->serializeBoolean(self::$SCHEMA_MANAGES_VPC_ENDPOINTS, $this->managesVpcEndpoints, 12);
        }
        if (isset($this->payerResponsibility)) {
            $serializer->serializeString(self::$SCHEMA_PAYER_RESPONSIBILITY, $this->payerResponsibility->value, 13);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 14);
        }
        if (isset($this->privateDnsNameVerificationState)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_NAME_VERIFICATION_STATE, $this->privateDnsNameVerificationState->value, 15);
        }
        if (isset($this->supportedIpAddressTypes)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_IP_ADDRESS_TYPES, $this->supportedIpAddressTypes, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceName,
            1 => $this->serviceId,
            2 => $this->serviceType,
            3 => $this->serviceRegion,
            4 => $this->availabilityZoneIds,
            5 => $this->availabilityZones,
            6 => $this->owner,
            7 => $this->baseEndpointDnsNames,
            8 => $this->privateDnsName,
            9 => $this->privateDnsNames,
            10 => $this->vpcEndpointPolicySupported,
            11 => $this->acceptanceRequired,
            12 => $this->managesVpcEndpoints,
            13 => $this->payerResponsibility,
            14 => $this->tags,
            15 => $this->privateDnsNameVerificationState,
            16 => $this->supportedIpAddressTypes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceName,
            $this->serviceId,
            $this->serviceType,
            $this->serviceRegion,
            $this->availabilityZoneIds,
            $this->availabilityZones,
            $this->owner,
            $this->baseEndpointDnsNames,
            $this->privateDnsName,
            $this->privateDnsNames,
            $this->vpcEndpointPolicySupported,
            $this->acceptanceRequired,
            $this->managesVpcEndpoints,
            $this->payerResponsibility,
            $this->tags,
            $this->privateDnsNameVerificationState,
            $this->supportedIpAddressTypes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
