<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpcEndpointServiceConfigurationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcEndpointServiceConfigurationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME;
    private static Schema $SCHEMA_REMOVE_PRIVATE_DNS_NAME;
    private static Schema $SCHEMA_ACCEPTANCE_REQUIRED;
    private static Schema $SCHEMA_ADD_NETWORK_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_REMOVE_NETWORK_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_ADD_GATEWAY_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_REMOVE_GATEWAY_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_ADD_SUPPORTED_IP_ADDRESS_TYPES;
    private static Schema $SCHEMA_REMOVE_SUPPORTED_IP_ADDRESS_TYPES;
    private static Schema $SCHEMA_ADD_SUPPORTED_REGIONS;
    private static Schema $SCHEMA_REMOVE_SUPPORTED_REGIONS;

    /**
     * @param ?string $serviceId The ID of the service.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $privateDnsName (Interface endpoint configuration) The private DNS name to assign to the endpoint
     *        service.
     * @param ?bool $removePrivateDnsName (Interface endpoint configuration) Removes the private DNS name of the endpoint
     *        service.
     * @param ?bool $acceptanceRequired Indicates whether requests to create an endpoint to the service must be accepted.
     * @param list<string>|null $addNetworkLoadBalancerArns
     * @param list<string>|null $removeNetworkLoadBalancerArns
     * @param list<string>|null $addGatewayLoadBalancerArns
     * @param list<string>|null $removeGatewayLoadBalancerArns
     * @param list<string>|null $addSupportedIpAddressTypes
     * @param list<string>|null $removeSupportedIpAddressTypes
     * @param list<string>|null $addSupportedRegions
     * @param list<string>|null $removeSupportedRegions
     */
    public function __construct(
        public readonly ?string $serviceId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $privateDnsName = null,
        public readonly ?bool $removePrivateDnsName = null,
        public readonly ?bool $acceptanceRequired = null,
        public readonly ?array $addNetworkLoadBalancerArns = null,
        public readonly ?array $removeNetworkLoadBalancerArns = null,
        public readonly ?array $addGatewayLoadBalancerArns = null,
        public readonly ?array $removeGatewayLoadBalancerArns = null,
        public readonly ?array $addSupportedIpAddressTypes = null,
        public readonly ?array $removeSupportedIpAddressTypes = null,
        public readonly ?array $addSupportedRegions = null,
        public readonly ?array $removeSupportedRegions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcEndpointServiceConfigurationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_PRIVATE_DNS_NAME = $m[2];
        self::$SCHEMA_REMOVE_PRIVATE_DNS_NAME = $m[3];
        self::$SCHEMA_ACCEPTANCE_REQUIRED = $m[4];
        self::$SCHEMA_ADD_NETWORK_LOAD_BALANCER_ARNS = $m[5];
        self::$SCHEMA_REMOVE_NETWORK_LOAD_BALANCER_ARNS = $m[6];
        self::$SCHEMA_ADD_GATEWAY_LOAD_BALANCER_ARNS = $m[7];
        self::$SCHEMA_REMOVE_GATEWAY_LOAD_BALANCER_ARNS = $m[8];
        self::$SCHEMA_ADD_SUPPORTED_IP_ADDRESS_TYPES = $m[9];
        self::$SCHEMA_REMOVE_SUPPORTED_IP_ADDRESS_TYPES = $m[10];
        self::$SCHEMA_ADD_SUPPORTED_REGIONS = $m[11];
        self::$SCHEMA_REMOVE_SUPPORTED_REGIONS = $m[12];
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
        if (isset($this->serviceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_ID, $this->serviceId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->privateDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_NAME, $this->privateDnsName, 2);
        }
        if (isset($this->removePrivateDnsName)) {
            $serializer->serializeBoolean(self::$SCHEMA_REMOVE_PRIVATE_DNS_NAME, $this->removePrivateDnsName, 3);
        }
        if (isset($this->acceptanceRequired)) {
            $serializer->serializeBoolean(self::$SCHEMA_ACCEPTANCE_REQUIRED, $this->acceptanceRequired, 4);
        }
        if (isset($this->addNetworkLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_ADD_NETWORK_LOAD_BALANCER_ARNS, $this->addNetworkLoadBalancerArns, 5);
        }
        if (isset($this->removeNetworkLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_NETWORK_LOAD_BALANCER_ARNS, $this->removeNetworkLoadBalancerArns, 6);
        }
        if (isset($this->addGatewayLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_ADD_GATEWAY_LOAD_BALANCER_ARNS, $this->addGatewayLoadBalancerArns, 7);
        }
        if (isset($this->removeGatewayLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_GATEWAY_LOAD_BALANCER_ARNS, $this->removeGatewayLoadBalancerArns, 8);
        }
        if (isset($this->addSupportedIpAddressTypes)) {
            $serializer->serializeList(self::$SCHEMA_ADD_SUPPORTED_IP_ADDRESS_TYPES, $this->addSupportedIpAddressTypes, 9);
        }
        if (isset($this->removeSupportedIpAddressTypes)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_SUPPORTED_IP_ADDRESS_TYPES, $this->removeSupportedIpAddressTypes, 10);
        }
        if (isset($this->addSupportedRegions)) {
            $serializer->serializeList(self::$SCHEMA_ADD_SUPPORTED_REGIONS, $this->addSupportedRegions, 11);
        }
        if (isset($this->removeSupportedRegions)) {
            $serializer->serializeList(self::$SCHEMA_REMOVE_SUPPORTED_REGIONS, $this->removeSupportedRegions, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceId,
            1 => $this->dryRun,
            2 => $this->privateDnsName,
            3 => $this->removePrivateDnsName,
            4 => $this->acceptanceRequired,
            5 => $this->addNetworkLoadBalancerArns,
            6 => $this->removeNetworkLoadBalancerArns,
            7 => $this->addGatewayLoadBalancerArns,
            8 => $this->removeGatewayLoadBalancerArns,
            9 => $this->addSupportedIpAddressTypes,
            10 => $this->removeSupportedIpAddressTypes,
            11 => $this->addSupportedRegions,
            12 => $this->removeSupportedRegions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceId,
            $this->dryRun,
            $this->privateDnsName,
            $this->removePrivateDnsName,
            $this->acceptanceRequired,
            $this->addNetworkLoadBalancerArns,
            $this->removeNetworkLoadBalancerArns,
            $this->addGatewayLoadBalancerArns,
            $this->removeGatewayLoadBalancerArns,
            $this->addSupportedIpAddressTypes,
            $this->removeSupportedIpAddressTypes,
            $this->addSupportedRegions,
            $this->removeSupportedRegions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
