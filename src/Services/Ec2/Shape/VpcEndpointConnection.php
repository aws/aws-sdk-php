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
 * Describes a VPC endpoint connection to a service.
 */
final class VpcEndpointConnection implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcEndpointConnection';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_ID;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_VPC_ENDPOINT_OWNER;
    private static Schema $SCHEMA_VPC_ENDPOINT_STATE;
    private static Schema $SCHEMA_CREATION_TIMESTAMP;
    private static Schema $SCHEMA_DNS_ENTRIES;
    private static Schema $SCHEMA_NETWORK_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_GATEWAY_LOAD_BALANCER_ARNS;
    private static Schema $SCHEMA_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_VPC_ENDPOINT_CONNECTION_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VPC_ENDPOINT_REGION;
    private static Schema $SCHEMA_PAYER_RESPONSIBILITIES;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_OWNER;

    public readonly ?State $vpcEndpointState;
    public readonly ?IpAddressType $ipAddressType;

    /**
     * @param ?string $serviceId The ID of the service to which the endpoint is connected.
     * @param ?string $vpcEndpointId The ID of the VPC endpoint.
     * @param ?string $vpcEndpointOwner The ID of the Amazon Web Services account that owns the VPC endpoint.
     * @param ?State $vpcEndpointState The state of the VPC endpoint.
     * @param ?float $creationTimestamp The date and time that the VPC endpoint was created.
     * @param list<\Aws\Services\Ec2\Shape\DnsEntry>|null $dnsEntries
     * @param list<string>|null $networkLoadBalancerArns
     * @param list<string>|null $gatewayLoadBalancerArns
     * @param ?IpAddressType $ipAddressType The IP address type for the endpoint.
     * @param ?string $vpcEndpointConnectionId The ID of the VPC endpoint connection.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $vpcEndpointRegion The Region of the endpoint.
     * @param list<\Aws\Services\Ec2\Shape\PayerResponsibilityEntry>|null $payerResponsibilities
     * @param ?string $transitGatewayAttachmentId The ID of the transit gateway attachment, if the connection is for a
     *        transit gateway attachment.
     * @param ?string $transitGatewayAttachmentOwner The ID of the Amazon Web Services account that owns the transit gateway
     *        attachment, if the connection is for a transit gateway attachment.
     */
    public function __construct(
        public readonly ?string $serviceId = null,
        public readonly ?string $vpcEndpointId = null,
        public readonly ?string $vpcEndpointOwner = null,
        State|string|null $vpcEndpointState = null,
        public readonly ?float $creationTimestamp = null,
        public readonly ?array $dnsEntries = null,
        public readonly ?array $networkLoadBalancerArns = null,
        public readonly ?array $gatewayLoadBalancerArns = null,
        IpAddressType|string|null $ipAddressType = null,
        public readonly ?string $vpcEndpointConnectionId = null,
        public readonly ?array $tags = null,
        public readonly ?string $vpcEndpointRegion = null,
        public readonly ?array $payerResponsibilities = null,
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $transitGatewayAttachmentOwner = null
    ) {
        $this->vpcEndpointState = $vpcEndpointState === null || $vpcEndpointState instanceof State ? $vpcEndpointState : State::fromValue($vpcEndpointState);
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
        $s = Schemas::vpcEndpointConnection();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_ID = $m[0];
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[1];
        self::$SCHEMA_VPC_ENDPOINT_OWNER = $m[2];
        self::$SCHEMA_VPC_ENDPOINT_STATE = $m[3];
        self::$SCHEMA_CREATION_TIMESTAMP = $m[4];
        self::$SCHEMA_DNS_ENTRIES = $m[5];
        self::$SCHEMA_NETWORK_LOAD_BALANCER_ARNS = $m[6];
        self::$SCHEMA_GATEWAY_LOAD_BALANCER_ARNS = $m[7];
        self::$SCHEMA_IP_ADDRESS_TYPE = $m[8];
        self::$SCHEMA_VPC_ENDPOINT_CONNECTION_ID = $m[9];
        self::$SCHEMA_TAGS = $m[10];
        self::$SCHEMA_VPC_ENDPOINT_REGION = $m[11];
        self::$SCHEMA_PAYER_RESPONSIBILITIES = $m[12];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[13];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_OWNER = $m[14];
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
        if (isset($this->vpcEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_ID, $this->vpcEndpointId, 1);
        }
        if (isset($this->vpcEndpointOwner)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_OWNER, $this->vpcEndpointOwner, 2);
        }
        if (isset($this->vpcEndpointState)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_STATE, $this->vpcEndpointState->value, 3);
        }
        if (isset($this->creationTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIMESTAMP, $this->creationTimestamp, 4);
        }
        if (isset($this->dnsEntries)) {
            $serializer->serializeList(self::$SCHEMA_DNS_ENTRIES, $this->dnsEntries, 5);
        }
        if (isset($this->networkLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_LOAD_BALANCER_ARNS, $this->networkLoadBalancerArns, 6);
        }
        if (isset($this->gatewayLoadBalancerArns)) {
            $serializer->serializeList(self::$SCHEMA_GATEWAY_LOAD_BALANCER_ARNS, $this->gatewayLoadBalancerArns, 7);
        }
        if (isset($this->ipAddressType)) {
            $serializer->serializeString(self::$SCHEMA_IP_ADDRESS_TYPE, $this->ipAddressType->value, 8);
        }
        if (isset($this->vpcEndpointConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_CONNECTION_ID, $this->vpcEndpointConnectionId, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
        if (isset($this->vpcEndpointRegion)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_REGION, $this->vpcEndpointRegion, 11);
        }
        if (isset($this->payerResponsibilities)) {
            $serializer->serializeList(self::$SCHEMA_PAYER_RESPONSIBILITIES, $this->payerResponsibilities, 12);
        }
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 13);
        }
        if (isset($this->transitGatewayAttachmentOwner)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_OWNER, $this->transitGatewayAttachmentOwner, 14);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceId,
            1 => $this->vpcEndpointId,
            2 => $this->vpcEndpointOwner,
            3 => $this->vpcEndpointState,
            4 => $this->creationTimestamp,
            5 => $this->dnsEntries,
            6 => $this->networkLoadBalancerArns,
            7 => $this->gatewayLoadBalancerArns,
            8 => $this->ipAddressType,
            9 => $this->vpcEndpointConnectionId,
            10 => $this->tags,
            11 => $this->vpcEndpointRegion,
            12 => $this->payerResponsibilities,
            13 => $this->transitGatewayAttachmentId,
            14 => $this->transitGatewayAttachmentOwner,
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
            $this->vpcEndpointId,
            $this->vpcEndpointOwner,
            $this->vpcEndpointState,
            $this->creationTimestamp,
            $this->dnsEntries,
            $this->networkLoadBalancerArns,
            $this->gatewayLoadBalancerArns,
            $this->ipAddressType,
            $this->vpcEndpointConnectionId,
            $this->tags,
            $this->vpcEndpointRegion,
            $this->payerResponsibilities,
            $this->transitGatewayAttachmentId,
            $this->transitGatewayAttachmentOwner
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
