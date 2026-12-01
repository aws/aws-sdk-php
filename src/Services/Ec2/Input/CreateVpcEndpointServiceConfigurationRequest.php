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

final class CreateVpcEndpointServiceConfigurationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVpcEndpointServiceConfigurationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ACCEPTANCE_REQUIRED;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME;
    private static Schema $SCHEMA_NETWORK_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_GATEWAY_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_SUPPORTED_IP_ADDRESS_TYPES;
    private static Schema $SCHEMA_SUPPORTED_REGIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $acceptanceRequired Indicates whether requests from service consumers to create an endpoint to your
     *        service must be accepted manually.
     * @param ?string $privateDnsName (Interface endpoint configuration) The private DNS name to assign to the VPC endpoint
     *        service.
     * @param list<string>|null $networkLoadBalancerArns
     * @param list<string>|null $gatewayLoadBalancerArns
     * @param list<string>|null $supportedIpAddressTypes
     * @param list<string>|null $supportedRegions
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see How to ensure idempotency.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?bool $dryRun = null,
        public readonly ?bool $acceptanceRequired = null,
        public readonly ?string $privateDnsName = null,
        public readonly ?array $networkLoadBalancerArns = null,
        public readonly ?array $gatewayLoadBalancerArns = null,
        public readonly ?array $supportedIpAddressTypes = null,
        public readonly ?array $supportedRegions = null,
        public readonly ?string $clientToken = null,
        public readonly ?array $tagSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVpcEndpointServiceConfigurationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_ACCEPTANCE_REQUIRED = $m[1];
        self::$SCHEMA_PRIVATE_DNS_NAME = $m[2];
        self::$SCHEMA_NETWORK_LOAD_BALANCER_ARNS = $m[3];
        self::$SCHEMA_GATEWAY_LOAD_BALANCER_ARNS = $m[4];
        self::$SCHEMA_SUPPORTED_IP_ADDRESS_TYPES = $m[5];
        self::$SCHEMA_SUPPORTED_REGIONS = $m[6];
        self::$SCHEMA_CLIENT_TOKEN = $m[7];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[8];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        }
        if (isset($this->acceptanceRequired)) {
            $serializer->serializeBoolean(self::$SCHEMA_ACCEPTANCE_REQUIRED, $this->acceptanceRequired, 1);
        }
        if (isset($this->privateDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_NAME, $this->privateDnsName, 2);
        }
        if (isset($this->networkLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_LOAD_BALANCER_ARNS, $this->networkLoadBalancerArns, 3);
        }
        if (isset($this->gatewayLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_GATEWAY_LOAD_BALANCER_ARNS, $this->gatewayLoadBalancerArns, 4);
        }
        if (isset($this->supportedIpAddressTypes)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_IP_ADDRESS_TYPES, $this->supportedIpAddressTypes, 5);
        }
        if (isset($this->supportedRegions)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_REGIONS, $this->supportedRegions, 6);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 7);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dryRun,
            1 => $this->acceptanceRequired,
            2 => $this->privateDnsName,
            3 => $this->networkLoadBalancerArns,
            4 => $this->gatewayLoadBalancerArns,
            5 => $this->supportedIpAddressTypes,
            6 => $this->supportedRegions,
            7 => $this->clientToken,
            8 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dryRun,
            $this->acceptanceRequired,
            $this->privateDnsName,
            $this->networkLoadBalancerArns,
            $this->gatewayLoadBalancerArns,
            $this->supportedIpAddressTypes,
            $this->supportedRegions,
            $this->clientToken,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
