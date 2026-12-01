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
 * Describes a customer gateway.
 */
final class CustomerGateway implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CustomerGateway';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CERTIFICATE_ARN;
    private static Schema $SCHEMA_DEVICE_NAME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_BGP_ASN_EXTENDED;
    private static Schema $SCHEMA_CUSTOMER_GATEWAY_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_IP_ADDRESS;
    private static Schema $SCHEMA_BGP_ASN;

    /**
     * @param ?string $certificateArn The Amazon Resource Name (ARN) for the customer gateway certificate.
     * @param ?string $deviceName The name of customer gateway device.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $bgpAsnExtended The customer gateway device's Border Gateway Protocol (BGP) Autonomous System Number
     *        (ASN). Valid values: 2,147,483,648 to 4,294,967,295
     * @param ?string $customerGatewayId The ID of the customer gateway.
     * @param ?string $state The current state of the customer gateway (pending | available | deleting | deleted).
     * @param ?string $type The type of VPN connection the customer gateway supports (ipsec.1).
     * @param ?string $ipAddress The IP address for the customer gateway device's outside interface. The address must be
     *        static. If OutsideIpAddressType in your VPN connection options is set to PrivateIpv4, you can use an RFC6598
     * or
     *        RFC1918 private IPv4 address. If OutsideIpAddressType is set to PublicIpv4, you can use a public IPv4 address.
     * If
     *        OutsideIpAddressType is set to Ipv6, you can use a public IPv6 address.
     * @param ?string $bgpAsn The customer gateway device's Border Gateway Protocol (BGP) Autonomous System Number (ASN).
     *        Valid values: 1 to 2,147,483,647
     */
    public function __construct(
        public readonly ?string $certificateArn = null,
        public readonly ?string $deviceName = null,
        public readonly ?array $tags = null,
        public readonly ?string $bgpAsnExtended = null,
        public readonly ?string $customerGatewayId = null,
        public readonly ?string $state = null,
        public readonly ?string $type = null,
        public readonly ?string $ipAddress = null,
        public readonly ?string $bgpAsn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::customerGateway();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CERTIFICATE_ARN = $m[0];
        self::$SCHEMA_DEVICE_NAME = $m[1];
        self::$SCHEMA_TAGS = $m[2];
        self::$SCHEMA_BGP_ASN_EXTENDED = $m[3];
        self::$SCHEMA_CUSTOMER_GATEWAY_ID = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_TYPE = $m[6];
        self::$SCHEMA_IP_ADDRESS = $m[7];
        self::$SCHEMA_BGP_ASN = $m[8];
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
        if (isset($this->certificateArn)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_ARN, $this->certificateArn, 0);
        }
        if (isset($this->deviceName)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_NAME, $this->deviceName, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
        if (isset($this->bgpAsnExtended)) {
            $serializer->serializeString(self::$SCHEMA_BGP_ASN_EXTENDED, $this->bgpAsnExtended, 3);
        }
        if (isset($this->customerGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_GATEWAY_ID, $this->customerGatewayId, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 5);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type, 6);
        }
        if (isset($this->ipAddress)) {
            $serializer->serializeString(self::$SCHEMA_IP_ADDRESS, $this->ipAddress, 7);
        }
        if (isset($this->bgpAsn)) {
            $serializer->serializeString(self::$SCHEMA_BGP_ASN, $this->bgpAsn, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->certificateArn,
            1 => $this->deviceName,
            2 => $this->tags,
            3 => $this->bgpAsnExtended,
            4 => $this->customerGatewayId,
            5 => $this->state,
            6 => $this->type,
            7 => $this->ipAddress,
            8 => $this->bgpAsn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->certificateArn,
            $this->deviceName,
            $this->tags,
            $this->bgpAsnExtended,
            $this->customerGatewayId,
            $this->state,
            $this->type,
            $this->ipAddress,
            $this->bgpAsn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
