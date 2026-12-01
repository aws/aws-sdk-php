<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\GatewayType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for CreateCustomerGateway.
 */
final class CreateCustomerGatewayRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateCustomerGatewayRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_BGP_ASN;
    private static Schema $SCHEMA_PUBLIC_IP;
    private static Schema $SCHEMA_CERTIFICATE_ARN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DEVICE_NAME;
    private static Schema $SCHEMA_IP_ADDRESS;
    private static Schema $SCHEMA_BGP_ASN_EXTENDED;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?GatewayType $type;

    /**
     * @param ?GatewayType $type The type of VPN connection that this customer gateway supports (ipsec.1).
     * @param ?int $bgpAsn For customer gateway devices that support BGP, specify the device's ASN. You must specify either
     *        BgpAsn or BgpAsnExtended when creating the customer gateway. If the ASN is larger than 2,147,483,647, you must
     * use
     *        BgpAsnExtended. Default: 65000 Valid values: 1 to 2,147,483,647
     * @param ?string $publicIp This member has been deprecated. The Internet-routable IP address for the customer gateway's
     *        outside interface. The address must be static.
     * @param ?string $certificateArn The Amazon Resource Name (ARN) for the customer gateway certificate.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $deviceName A name for the customer gateway device. Length Constraints: Up to 255 characters.
     * @param ?string $ipAddress The IP address for the customer gateway device's outside interface. The address must be
     *        static. If OutsideIpAddressType in your VPN connection options is set to PrivateIpv4, you can use an RFC6598
     * or
     *        RFC1918 private IPv4 address. If OutsideIpAddressType is set to Ipv6, you can use an IPv6 address.
     * @param ?int $bgpAsnExtended For customer gateway devices that support BGP, specify the device's ASN. You must specify
     *        either BgpAsn or BgpAsnExtended when creating the customer gateway. If the ASN is larger than 2,147,483,647,
     * you must
     *        use BgpAsnExtended. Valid values: 2,147,483,648 to 4,294,967,295
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        GatewayType|string|null $type = null,
        public readonly ?int $bgpAsn = null,
        public readonly ?string $publicIp = null,
        public readonly ?string $certificateArn = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $deviceName = null,
        public readonly ?string $ipAddress = null,
        public readonly ?int $bgpAsnExtended = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->type = $type === null || $type instanceof GatewayType ? $type : GatewayType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createCustomerGatewayRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TYPE = $m[0];
        self::$SCHEMA_BGP_ASN = $m[1];
        self::$SCHEMA_PUBLIC_IP = $m[2];
        self::$SCHEMA_CERTIFICATE_ARN = $m[3];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[4];
        self::$SCHEMA_DEVICE_NAME = $m[5];
        self::$SCHEMA_IP_ADDRESS = $m[6];
        self::$SCHEMA_BGP_ASN_EXTENDED = $m[7];
        self::$SCHEMA_DRY_RUN = $m[8];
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
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 0);
        }
        if (isset($this->bgpAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_BGP_ASN, $this->bgpAsn, 1);
        }
        if (isset($this->publicIp)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP, $this->publicIp, 2);
        }
        if (isset($this->certificateArn)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_ARN, $this->certificateArn, 3);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 4);
        }
        if (isset($this->deviceName)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_NAME, $this->deviceName, 5);
        }
        if (isset($this->ipAddress)) {
            $serializer->serializeString(self::$SCHEMA_IP_ADDRESS, $this->ipAddress, 6);
        }
        if (isset($this->bgpAsnExtended)) {
            $serializer->serializeInteger(self::$SCHEMA_BGP_ASN_EXTENDED, $this->bgpAsnExtended, 7);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->type,
            1 => $this->bgpAsn,
            2 => $this->publicIp,
            3 => $this->certificateArn,
            4 => $this->tagSpecifications,
            5 => $this->deviceName,
            6 => $this->ipAddress,
            7 => $this->bgpAsnExtended,
            8 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->type,
            $this->bgpAsn,
            $this->publicIp,
            $this->certificateArn,
            $this->tagSpecifications,
            $this->deviceName,
            $this->ipAddress,
            $this->bgpAsnExtended,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
