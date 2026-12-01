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
 * Describes an EC2 Instance Connect Endpoint.
 */
final class Ec2InstanceConnectEndpoint implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Ec2InstanceConnectEndpoint';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_INSTANCE_CONNECT_ENDPOINT_ID;
    private static Schema $SCHEMA_INSTANCE_CONNECT_ENDPOINT_ARN;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;
    private static Schema $SCHEMA_DNS_NAME;
    private static Schema $SCHEMA_FIPS_DNS_NAME;
    private static Schema $SCHEMA_NETWORK_INTERFACE_IDS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_CREATED_AT;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_PRESERVE_CLIENT_IP;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_IP_ADDRESS_TYPE;
    private static Schema $SCHEMA_PUBLIC_DNS_NAMES;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?Ec2InstanceConnectEndpointState $state;
    public readonly ?IpAddressType $ipAddressType;

    /**
     * @param ?string $ownerId The ID of the Amazon Web Services account that created the EC2 Instance Connect Endpoint.
     * @param ?string $instanceConnectEndpointId The ID of the EC2 Instance Connect Endpoint.
     * @param ?string $instanceConnectEndpointArn The Amazon Resource Name (ARN) of the EC2 Instance Connect Endpoint.
     * @param ?Ec2InstanceConnectEndpointState $state The current state of the EC2 Instance Connect Endpoint.
     * @param ?string $stateMessage The message for the current state of the EC2 Instance Connect Endpoint. Can include a
     *        failure message.
     * @param ?string $dnsName The DNS name of the EC2 Instance Connect Endpoint.
     * @param ?string $fipsDnsName The Federal Information Processing Standards (FIPS) compliant DNS name of the EC2
     *        Instance Connect Endpoint.
     * @param list<string>|null $networkInterfaceIds
     * @param ?string $vpcId The ID of the VPC in which the EC2 Instance Connect Endpoint was created.
     * @param ?string $availabilityZone The Availability Zone of the EC2 Instance Connect Endpoint.
     * @param ?float $createdAt The date and time that the EC2 Instance Connect Endpoint was created.
     * @param ?string $subnetId The ID of the subnet in which the EC2 Instance Connect Endpoint was created.
     * @param ?bool $preserveClientIp Indicates whether your client's IP address is preserved as the source when you connect
     *        to a resource. The following are the possible values. true - Use the IP address of the client. Your instance
     * must
     *        have an IPv4 address. false - Use the IP address of the network interface. Default: false
     * @param list<string>|null $securityGroupIds
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?IpAddressType $ipAddressType The IP address type of the endpoint.
     * @param ?InstanceConnectEndpointPublicDnsNames $publicDnsNames The public DNS names of the endpoint.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the EC2 Instance Connect Endpoint.
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $instanceConnectEndpointId = null,
        public readonly ?string $instanceConnectEndpointArn = null,
        Ec2InstanceConnectEndpointState|string|null $state = null,
        public readonly ?string $stateMessage = null,
        public readonly ?string $dnsName = null,
        public readonly ?string $fipsDnsName = null,
        public readonly ?array $networkInterfaceIds = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?float $createdAt = null,
        public readonly ?string $subnetId = null,
        public readonly ?bool $preserveClientIp = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?array $tags = null,
        IpAddressType|string|null $ipAddressType = null,
        public readonly ?InstanceConnectEndpointPublicDnsNames $publicDnsNames = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->state = $state === null || $state instanceof Ec2InstanceConnectEndpointState ? $state : Ec2InstanceConnectEndpointState::fromValue($state);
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
        $s = Schemas::ec2InstanceConnectEndpoint();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_INSTANCE_CONNECT_ENDPOINT_ID = $m[1];
        self::$SCHEMA_INSTANCE_CONNECT_ENDPOINT_ARN = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_STATE_MESSAGE = $m[4];
        self::$SCHEMA_DNS_NAME = $m[5];
        self::$SCHEMA_FIPS_DNS_NAME = $m[6];
        self::$SCHEMA_NETWORK_INTERFACE_IDS = $m[7];
        self::$SCHEMA_VPC_ID = $m[8];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[9];
        self::$SCHEMA_CREATED_AT = $m[10];
        self::$SCHEMA_SUBNET_ID = $m[11];
        self::$SCHEMA_PRESERVE_CLIENT_IP = $m[12];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[13];
        self::$SCHEMA_TAGS = $m[14];
        self::$SCHEMA_IP_ADDRESS_TYPE = $m[15];
        self::$SCHEMA_PUBLIC_DNS_NAMES = $m[16];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[17];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 0);
        }
        if (isset($this->instanceConnectEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_CONNECT_ENDPOINT_ID, $this->instanceConnectEndpointId, 1);
        }
        if (isset($this->instanceConnectEndpointArn)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_CONNECT_ENDPOINT_ARN, $this->instanceConnectEndpointArn, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 4);
        }
        if (isset($this->dnsName)) {
            $serializer->serializeString(self::$SCHEMA_DNS_NAME, $this->dnsName, 5);
        }
        if (isset($this->fipsDnsName)) {
            $serializer->serializeString(self::$SCHEMA_FIPS_DNS_NAME, $this->fipsDnsName, 6);
        }
        if (isset($this->networkInterfaceIds)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_INTERFACE_IDS, $this->networkInterfaceIds, 7);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 8);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 9);
        }
        if (isset($this->createdAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_AT, $this->createdAt, 10);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 11);
        }
        if (isset($this->preserveClientIp)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRESERVE_CLIENT_IP, $this->preserveClientIp, 12);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 13);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 14);
        }
        if (isset($this->ipAddressType)) {
            $serializer->serializeString(self::$SCHEMA_IP_ADDRESS_TYPE, $this->ipAddressType->value, 15);
        }
        if (isset($this->publicDnsNames)) {
            $serializer->serializeStruct(self::$SCHEMA_PUBLIC_DNS_NAMES, $this->publicDnsNames, 16);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 17);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->instanceConnectEndpointId,
            2 => $this->instanceConnectEndpointArn,
            3 => $this->state,
            4 => $this->stateMessage,
            5 => $this->dnsName,
            6 => $this->fipsDnsName,
            7 => $this->networkInterfaceIds,
            8 => $this->vpcId,
            9 => $this->availabilityZone,
            10 => $this->createdAt,
            11 => $this->subnetId,
            12 => $this->preserveClientIp,
            13 => $this->securityGroupIds,
            14 => $this->tags,
            15 => $this->ipAddressType,
            16 => $this->publicDnsNames,
            17 => $this->availabilityZoneId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ownerId,
            $this->instanceConnectEndpointId,
            $this->instanceConnectEndpointArn,
            $this->state,
            $this->stateMessage,
            $this->dnsName,
            $this->fipsDnsName,
            $this->networkInterfaceIds,
            $this->vpcId,
            $this->availabilityZone,
            $this->createdAt,
            $this->subnetId,
            $this->preserveClientIp,
            $this->securityGroupIds,
            $this->tags,
            $this->ipAddressType,
            $this->publicDnsNames,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
